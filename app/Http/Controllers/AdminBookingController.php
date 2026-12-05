<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $bookings = Booking::query()
            ->with(['user', 'room'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('meeting_date', $date))
            ->when($filters['room_id'] ?? null, fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(function ($nested) use ($term) {
                    $nested->where('booking_code', 'like', "%{$term}%")
                        ->orWhere('meeting_name', 'like', "%{$term}%")
                        ->orWhere('requester_name', 'like', "%{$term}%")
                        ->orWhereHas('room', fn ($rooms) => $rooms->where('name', 'like', "%{$term}%"));
                });
            })
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('meeting-ui.admin.approval.index', [
            'role' => 'admin',
            'menu' => 'bookings',
            'bookings' => $bookings,
            'rooms' => Room::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function show(int $booking, BookingService $bookingService): View
    {
        $record = Booking::query()
            ->with(['user', 'room', 'reviewer', 'schedule'])
            ->findOrFail($booking);

        $conflict = null;
        if ($record->status === Booking::STATUS_PENDING) {
            $conflict = $bookingService->conflictingBooking(
                $record->room_id,
                $record->meeting_date->format('Y-m-d'),
                substr($record->start_time, 0, 5),
                substr($record->end_time, 0, 5),
                $record->id
            );
        }

        return view('meeting-ui.admin.approval.show', [
            'role' => 'admin',
            'menu' => 'bookings',
            'booking' => $record,
            'conflict' => $conflict,
        ]);
    }

    public function approve(int $booking, BookingService $bookingService): RedirectResponse
    {
        $bookingService->approve($booking, auth()->id());

        return redirect()
            ->route('meeting-ui.admin.bookings.show', $booking)
            ->with('success', 'Pengajuan disetujui dan jadwal resmi berhasil dibuat.');
    }

    public function reject(Request $request, int $booking, BookingService $bookingService): RedirectResponse
    {
        $attributes = $request->validate([
            'admin_note' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $bookingService->reject($booking, $request->user()->id, $attributes['admin_note']);

        return redirect()
            ->route('meeting-ui.admin.bookings.show', $booking)
            ->with('success', 'Pengajuan ditolak dan alasan telah disimpan.');
    }
}
