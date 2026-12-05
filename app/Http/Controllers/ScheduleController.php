<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Schedule;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function userIndex(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
        ]);

        $schedules = Schedule::query()
            ->with('booking.room')
            ->whereHas('booking', fn ($query) => $query
                ->where('status', Booking::STATUS_APPROVED)
                ->when($filters['date'] ?? null, fn ($bookings, $date) => $bookings->whereDate('meeting_date', $date))
                ->when($filters['room_id'] ?? null, fn ($bookings, $roomId) => $bookings->where('room_id', $roomId)))
            ->get()
            ->sortBy(fn (Schedule $schedule) => $schedule->booking->meeting_date->format('Y-m-d').' '.$schedule->booking->start_time)
            ->values();

        return view('meeting-ui.petugas.jadwal.kalender', [
            'role' => 'user',
            'menu' => 'schedules',
            'schedules' => $schedules,
            'rooms' => Room::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function adminIndex(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
        ]);

        $schedules = Schedule::query()
            ->with('booking.room')
            ->whereHas('booking', fn ($query) => $query
                ->where('status', Booking::STATUS_APPROVED)
                ->when($filters['date'] ?? null, fn ($bookings, $date) => $bookings->whereDate('meeting_date', $date))
                ->when($filters['room_id'] ?? null, fn ($bookings, $roomId) => $bookings->where('room_id', $roomId)))
            ->get()
            ->sortBy(fn (Schedule $schedule) => $schedule->booking->meeting_date->format('Y-m-d').' '.$schedule->booking->start_time)
            ->values();

        return view('meeting-ui.admin.schedules.index', [
            'role' => 'admin',
            'menu' => 'schedules',
            'schedules' => $schedules,
            'rooms' => Room::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function edit(int $booking): View
    {
        $record = Booking::query()->with('schedule')->findOrFail($booking);
        abort_unless($record->status === Booking::STATUS_APPROVED && $record->schedule, 404);

        return view('meeting-ui.admin.schedules.edit', [
            'role' => 'admin',
            'menu' => 'schedules',
            'booking' => $record,
            'rooms' => Room::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $booking, BookingService $bookingService): RedirectResponse
    {
        $attributes = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'meeting_name' => ['required', 'string', 'max:200'],
            'meeting_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
        ]);

        $bookingService->updateApprovedSchedule($booking, $attributes);

        return redirect()
            ->route('meeting-ui.admin.schedules.index')
            ->with('success', 'Jadwal resmi berhasil diperbarui.');
    }
}
