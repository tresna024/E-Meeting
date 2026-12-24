<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function userIndex(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
        ]);

        $hasAvailabilitySearch = filled($filters['date'] ?? null)
            || filled($filters['start_time'] ?? null)
            || filled($filters['end_time'] ?? null);

        if ($hasAvailabilitySearch && (! filled($filters['date'] ?? null)
            || ! filled($filters['start_time'] ?? null)
            || ! filled($filters['end_time'] ?? null))) {
            return back()->withErrors([
                'date' => 'Tanggal, jam mulai, dan jam selesai harus diisi untuk memeriksa ketersediaan.',
            ])->withInput();
        }

        if ($hasAvailabilitySearch && $filters['end_time'] <= $filters['start_time']) {
            return back()->withErrors([
                'end_time' => 'Jam selesai harus setelah jam mulai.',
            ])->withInput();
        }

        if ($hasAvailabilitySearch
            && $filters['date'] === today()->toDateString()
            && $filters['start_time'] <= now()->format('H:i')) {
            return back()->withErrors([
                'start_time' => 'Waktu mulai tidak boleh berada di masa lalu.',
            ])->withInput();
        }

        $rooms = Room::query()
            ->where('is_active', true)
            ->when($filters['q'] ?? null, function ($query, $term): void {
                $query->where(function ($nested) use ($term): void {
                    $nested->where('name', 'like', "%{$term}%")
                        ->orWhere('location', 'like', "%{$term}%")
                        ->orWhere('facilities', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        $roomSchedules = Booking::query()
            ->whereIn('room_id', $rooms->getCollection()->pluck('id'))
            ->where('status', Booking::STATUS_APPROVED)
            ->whereHas('schedule')
            ->where(function ($query): void {
                $query->whereDate('meeting_date', '>', today())
                    ->orWhere(function ($todayQuery): void {
                        $todayQuery->whereDate('meeting_date', today())
                            ->whereTime('start_time', '>=', now()->format('H:i:s'));
                    });
            })
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->get(['id', 'room_id', 'meeting_name', 'meeting_date', 'start_time', 'end_time'])
            ->groupBy('room_id')
            ->map(fn ($bookings) => $bookings->take(5)->map(fn (Booking $booking) => [
                'agenda' => $booking->meeting_name,
                'date' => $booking->meeting_date->translatedFormat('d M Y'),
                'time' => substr($booking->start_time, 0, 5).'–'.substr($booking->end_time, 0, 5),
            ])->values());

        $busyRoomIds = collect();
        if ($hasAvailabilitySearch) {
            $busyRoomIds = Booking::query()
                ->whereDate('meeting_date', $filters['date'])
                ->where('status', Booking::STATUS_APPROVED)
                ->whereHas('schedule')
                ->whereTime('start_time', '<', $filters['end_time'].':00')
                ->whereTime('end_time', '>', $filters['start_time'].':00')
                ->pluck('room_id');
        }

        return view('meeting-ui.petugas.jadwal.index', [
            'role' => 'user',
            'menu' => 'rooms',
            'rooms' => $rooms,
            'filters' => $filters,
            'hasAvailabilitySearch' => $hasAvailabilitySearch,
            'busyRoomIds' => $busyRoomIds,
            'bookingRooms' => Room::query()->where('is_active', true)->orderBy('name')->get(),
            'bookingDefaults' => [
                'meeting_date' => $filters['date'] ?? '',
                'start_time' => $filters['start_time'] ?? '',
                'end_time' => $filters['end_time'] ?? '',
            ],
            'bookingSelectedRoom' => null,
            'submissionToken' => (string) Str::uuid(),
            'roomSchedules' => $roomSchedules,
        ]);
    }

    public function userShow(Request $request, Room $room): View
    {
        abort_unless($room->is_active, 404);

        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);
        $date = $filters['date'] ?? today()->toDateString();

        $schedules = Schedule::query()
            ->select('schedules.*')
            ->join('bookings as schedule_bookings', 'schedule_bookings.id', '=', 'schedules.booking_id')
            ->with('booking.room')
            ->where('schedule_bookings.room_id', $room->id)
            ->where('schedule_bookings.status', Booking::STATUS_APPROVED)
            ->whereDate('schedule_bookings.meeting_date', $date)
            ->orderBy('schedule_bookings.start_time')
            ->orderBy('schedules.id')
            ->paginate(5)
            ->withQueryString();

        return view('meeting-ui.petugas.jadwal.show', [
            'role' => 'user',
            'menu' => 'rooms',
            'room' => $room,
            'date' => $date,
            'schedules' => $schedules,
        ]);
    }

    public function adminIndex(): View
    {
        return view('meeting-ui.admin.ruangan.index', [
            'role' => 'admin',
            'menu' => 'rooms',
            'rooms' => Room::query()->orderBy('name')->paginate(5),
        ]);
    }

    public function create(): View
    {
        return view('meeting-ui.admin.ruangan.create', [
            'role' => 'admin',
            'menu' => 'rooms',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Room::create($this->validatedRoom($request));

        return redirect()->route('meeting-ui.admin.rooms.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('meeting-ui.admin.ruangan.edit', [
            'role' => 'admin',
            'menu' => 'rooms',
            'room' => $room,
        ]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $attributes = $this->validatedRoom($request);
        DB::transaction(function () use ($room, $attributes): void {
            $lockedRoom = Room::query()->lockForUpdate()->findOrFail($room->id);
            $lockedRoom->update($attributes);
        });

        return redirect()->route('meeting-ui.admin.rooms.index')->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function deactivate(Room $room): RedirectResponse
    {
        DB::transaction(function () use ($room): void {
            $lockedRoom = Room::query()->lockForUpdate()->findOrFail($room->id);
            $lockedRoom->update(['is_active' => false]);
        });

        return redirect()->route('meeting-ui.admin.rooms.index')->with('success', 'Ruangan dinonaktifkan. Riwayat dan jadwal lama tetap disimpan.');
    }

    private function validatedRoom(Request $request): array
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'facilities' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', Rule::in(['0', '1', 0, 1])],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $attributes['image'] = $request->file('image')->store('rooms', 'public');
        }

        return $attributes;
    }
}
