<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $counts = Booking::query()
            ->where('user_id', $request->user()->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('meeting-ui.petugas.dashboard.index', [
            'role' => 'user',
            'menu' => 'dashboard',
            'bookingCounts' => [
                'pending' => (int) ($counts[Booking::STATUS_PENDING] ?? 0),
                'approved' => (int) ($counts[Booking::STATUS_APPROVED] ?? 0),
                'rejected' => (int) ($counts[Booking::STATUS_REJECTED] ?? 0),
            ],
            'recentBookings' => Booking::query()
                ->with('room')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->limit(5)
                ->get(),
            'upcomingSchedules' => Schedule::query()
                ->with('booking.room')
                ->whereHas('booking', fn ($query) => $query
                    ->where('status', Booking::STATUS_APPROVED)
                    ->whereDate('meeting_date', '>=', today()))
                ->get()
                ->sortBy(fn (Schedule $schedule) => $schedule->booking->meeting_date->format('Y-m-d').' '.$schedule->booking->start_time)
                ->take(5)
                ->values(),
        ]);
    }
}
