<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Return an overlapping approved booking for the requested interval.
     */
    public function conflictingBooking(
        int $roomId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $exceptBookingId = null,
        bool $lock = false
    ): ?Booking {
        $startTime = $this->databaseTime($startTime);
        $endTime = $this->databaseTime($endTime);
        $query = Booking::query()
            ->where('room_id', $roomId)
            ->whereDate('meeting_date', $date)
            ->where('status', Booking::STATUS_APPROVED)
            ->whereHas('schedule')
            ->whereTime('start_time', '<', $endTime)
            ->whereTime('end_time', '>', $startTime);

        if ($exceptBookingId !== null) {
            $query->where('id', '<>', $exceptBookingId);
        }

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * @return array{booking: Booking, duplicate: bool}
     */
    public function submit(User $user, array $attributes): array
    {
        $existing = Booking::query()
            ->where('submission_token', $attributes['submission_token'])
            ->first();

        if ($existing) {
            $this->assertSameSubmission($existing, $user, $attributes);

            return ['booking' => $existing, 'duplicate' => true];
        }

        try {
            $booking = DB::transaction(function () use ($user, $attributes): Booking {
                $room = Room::query()
                    ->whereKey($attributes['room_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->assertRoomCanBeBooked($room);
                $this->assertValidInterval($attributes['meeting_date'], $attributes['start_time'], $attributes['end_time']);

                if ($this->conflictingBooking(
                    $room->id,
                    $attributes['meeting_date'],
                    $attributes['start_time'],
                    $attributes['end_time'],
                    lock: true
                )) {
                    throw ValidationException::withMessages([
                        'room_id' => 'Ruangan sudah memiliki jadwal resmi pada waktu tersebut. Pilih waktu atau ruangan lain.',
                    ]);
                }

                return Booking::create([
                    'booking_code' => $this->newBookingCode(),
                    'submission_token' => $attributes['submission_token'],
                    'user_id' => $user->id,
                    'room_id' => $room->id,
                    'requester_name' => $attributes['requester_name'],
                    'meeting_name' => $attributes['meeting_name'],
                    'meeting_date' => $attributes['meeting_date'],
                    'start_time' => $this->databaseTime($attributes['start_time']),
                    'end_time' => $this->databaseTime($attributes['end_time']),
                    'status' => Booking::STATUS_PENDING,
                ]);
            }, attempts: 3);
        } catch (QueryException $exception) {
            $existing = Booking::query()
                ->where('submission_token', $attributes['submission_token'])
                ->first();

            if (! $existing) {
                throw $exception;
            }

            $this->assertSameSubmission($existing, $user, $attributes);

            return ['booking' => $existing, 'duplicate' => true];
        }

        return ['booking' => $booking, 'duplicate' => false];
    }

    public function approve(int $bookingId, int $reviewerId): Booking
    {
        return DB::transaction(function () use ($bookingId, $reviewerId): Booking {
            $snapshot = Booking::query()->findOrFail($bookingId);
            $room = Room::query()->whereKey($snapshot->room_id)->lockForUpdate()->firstOrFail();
            $booking = Booking::query()->lockForUpdate()->findOrFail($bookingId);

            if ((int) $booking->room_id !== (int) $room->id) {
                throw ValidationException::withMessages([
                    'booking' => 'Jadwal berubah saat diproses. Muat ulang halaman lalu coba kembali.',
                ]);
            }

            if ($booking->status !== Booking::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'booking' => 'Hanya pengajuan berstatus Menunggu yang dapat disetujui.',
                ]);
            }

            $this->assertRoomCanBeBooked($room);
            $this->assertValidInterval(
                $booking->meeting_date->format('Y-m-d'),
                substr($booking->start_time, 0, 5),
                substr($booking->end_time, 0, 5)
            );

            if ($this->conflictingBooking(
                $room->id,
                $booking->meeting_date->format('Y-m-d'),
                substr($booking->start_time, 0, 5),
                substr($booking->end_time, 0, 5),
                $booking->id,
                lock: true
            )) {
                throw ValidationException::withMessages([
                    'booking' => 'Jadwal bertabrakan dengan pemesanan resmi lain. Pengajuan tetap Menunggu.',
                ]);
            }

            $booking->forceFill([
                'status' => Booking::STATUS_APPROVED,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
                'admin_note' => null,
            ])->save();

            Schedule::query()->firstOrCreate(['booking_id' => $booking->id]);

            return $booking->fresh(['room', 'schedule']);
        }, attempts: 3);
    }

    public function reject(int $bookingId, int $reviewerId, string $reason): Booking
    {
        return DB::transaction(function () use ($bookingId, $reviewerId, $reason): Booking {
            $snapshot = Booking::query()->findOrFail($bookingId);
            $room = Room::query()->whereKey($snapshot->room_id)->lockForUpdate()->firstOrFail();
            $booking = Booking::query()->lockForUpdate()->findOrFail($bookingId);

            if ((int) $booking->room_id !== (int) $room->id) {
                throw ValidationException::withMessages([
                    'booking' => 'Jadwal berubah saat diproses. Muat ulang halaman lalu coba kembali.',
                ]);
            }

            if ($booking->status !== Booking::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'booking' => 'Hanya pengajuan berstatus Menunggu yang dapat ditolak.',
                ]);
            }

            $booking->forceFill([
                'status' => Booking::STATUS_REJECTED,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
                'admin_note' => $reason,
            ])->save();

            return $booking->fresh(['room', 'reviewer']);
        }, attempts: 3);
    }

    public function updateApprovedSchedule(int $bookingId, array $attributes): Booking
    {
        return DB::transaction(function () use ($bookingId, $attributes): Booking {
            $snapshot = Booking::query()->findOrFail($bookingId);
            $roomIds = collect([$snapshot->room_id, (int) $attributes['room_id']])
                ->unique()
                ->sort()
                ->values();
            $rooms = Room::query()
                ->whereIn('id', $roomIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $booking = Booking::query()->lockForUpdate()->findOrFail($bookingId);

            if ((int) $booking->room_id !== (int) $snapshot->room_id) {
                throw ValidationException::withMessages([
                    'booking' => 'Jadwal berubah saat diedit. Muat ulang halaman lalu coba kembali.',
                ]);
            }

            if ($booking->status !== Booking::STATUS_APPROVED || ! $booking->schedule) {
                throw ValidationException::withMessages([
                    'booking' => 'Hanya jadwal resmi yang dapat diubah dari halaman ini.',
                ]);
            }

            $room = $rooms->get((int) $attributes['room_id']);

            if (! $room) {
                throw ValidationException::withMessages([
                    'room_id' => 'Ruangan tidak ditemukan.',
                ]);
            }

            $this->assertRoomCanBeBooked($room);
            $this->assertValidInterval($attributes['meeting_date'], $attributes['start_time'], $attributes['end_time']);

            if ($this->conflictingBooking(
                $room->id,
                $attributes['meeting_date'],
                $attributes['start_time'],
                $attributes['end_time'],
                $booking->id,
                lock: true
            )) {
                throw ValidationException::withMessages([
                    'room_id' => 'Jadwal bertabrakan dengan pemesanan resmi lain.',
                ]);
            }

            $booking->fill([
                'room_id' => $room->id,
                'meeting_name' => $attributes['meeting_name'],
                'meeting_date' => $attributes['meeting_date'],
                'start_time' => $this->databaseTime($attributes['start_time']),
                'end_time' => $this->databaseTime($attributes['end_time']),
            ])->save();

            return $booking->fresh(['room', 'schedule']);
        }, attempts: 3);
    }

    private function assertRoomCanBeBooked(Room $room): void
    {
        if (! $room->is_active) {
            throw ValidationException::withMessages([
                'room_id' => 'Ruangan tidak aktif dan tidak dapat digunakan untuk pemesanan baru.',
            ]);
        }
    }

    private function assertValidInterval(string $date, string $startTime, string $endTime): void
    {
        if ($endTime <= $startTime) {
            throw ValidationException::withMessages([
                'end_time' => 'Jam selesai harus setelah jam mulai.',
            ]);
        }

        $startsAt = Carbon::parse("$date $startTime", config('app.timezone'));

        if ($startsAt->lessThanOrEqualTo(now())) {
            throw ValidationException::withMessages([
                'start_time' => 'Waktu mulai tidak boleh berada di masa lalu.',
            ]);
        }
    }

    private function newBookingCode(): string
    {
        do {
            $code = 'EM-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }

    private function databaseTime(string $time): string
    {
        return strlen($time) === 5 ? $time.':00' : $time;
    }

    private function assertSameSubmission(Booking $existing, User $user, array $attributes): void
    {
        $sameRequest = $existing->user_id === $user->id
            && (int) $existing->room_id === (int) $attributes['room_id']
            && $existing->requester_name === $attributes['requester_name']
            && $existing->meeting_name === $attributes['meeting_name']
            && $existing->meeting_date->format('Y-m-d') === $attributes['meeting_date']
            && substr($existing->start_time, 0, 5) === $attributes['start_time']
            && substr($existing->end_time, 0, 5) === $attributes['end_time'];

        if (! $sameRequest) {
            throw ValidationException::withMessages([
                'submission_token' => 'Token pengajuan telah digunakan untuk data yang berbeda. Muat ulang formulir.',
            ]);
        }
    }
}
