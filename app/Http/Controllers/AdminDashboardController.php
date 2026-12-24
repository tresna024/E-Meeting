<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();
        $counts = Booking::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $todaySchedules = Schedule::query()
            ->with('booking.room')
            ->whereHas('booking', fn ($query) => $query
                ->where('status', Booking::STATUS_APPROVED)
                ->whereDate('meeting_date', $today))
            ->get()
            ->sortBy(fn (Schedule $schedule) => $schedule->booking->start_time)
            ->values();

        return view('meeting-ui.admin.dashboard.index', [
            'role' => 'admin',
            'menu' => 'dashboard',
            'roomCount' => Room::query()->count(),
            'activeRoomCount' => Room::query()->where('is_active', true)->count(),
            'rooms' => Room::query()->orderBy('name')->get(['id', 'name']),
            'todayMeetingCount' => $todaySchedules->count(),
            'todaySchedules' => $todaySchedules,
            'bookingCounts' => [
                'pending' => (int) ($counts[Booking::STATUS_PENDING] ?? 0),
                'approved' => (int) ($counts[Booking::STATUS_APPROVED] ?? 0),
                'rejected' => (int) ($counts[Booking::STATUS_REJECTED] ?? 0),
            ],
            'recentBookings' => Booking::query()
                ->with(['user', 'room'])
                ->latest()
                ->paginate(5)
                ->withQueryString(),
            'calendarMeetings' => Schedule::query()
                ->with('booking.room')
                ->get()
                ->filter(fn (Schedule $schedule) => $schedule->booking->status === Booking::STATUS_APPROVED)
                ->sortBy(fn (Schedule $schedule) => $schedule->booking->meeting_date->format('Y-m-d').' '.$schedule->booking->start_time)
                ->values()
                ->map(fn (Schedule $schedule) => [
                    'id' => $schedule->booking->id,
                    'title' => $schedule->booking->meeting_name,
                    'room' => $schedule->booking->room->name,
                    'date' => $schedule->booking->meeting_date->format('Y-m-d'),
                    'start' => substr($schedule->booking->start_time, 0, 5),
                    'end' => substr($schedule->booking->end_time, 0, 5),
                    'status' => Booking::STATUS_APPROVED,
                    'organizer' => $schedule->booking->requester_name,
                    'attendees' => null,
                    'notes' => '',
                ]),
        ]);
    }
}
