<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserBookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $bookings = Booking::query()
            ->with('room')
            ->where('user_id', $request->user()->id)
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(function ($nested) use ($term) {
                    $nested->where('booking_code', 'like', "%{$term}%")
                        ->orWhere('meeting_name', 'like', "%{$term}%")
                        ->orWhereHas('room', fn ($rooms) => $rooms->where('name', 'like', "%{$term}%"));
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('meeting-ui.petugas.pemesanan.index', [
            'role' => 'user',
            'menu' => 'bookings',
            'bookings' => $bookings,
            'filters' => $filters,
            'bookingRooms' => Room::query()->where('is_active', true)->orderBy('name')->get(),
            'bookingDefaults' => [],
            'bookingSelectedRoom' => null,
            'submissionToken' => (string) Str::uuid(),
        ]);
    }

    public function create(Request $request): View
    {
        $rooms = Room::query()->where('is_active', true)->orderBy('name')->get();
        abort_if($rooms->isEmpty(), 503, 'Belum ada ruangan aktif untuk dipesan.');

        $defaults = $request->validate([
            'meeting_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
        ]);
        $selectedRoom = $request->query('room_id');
        if ($selectedRoom !== null) {
            abort_unless($rooms->contains('id', (int) $selectedRoom), 404);
        }

        return view('meeting-ui.petugas.pemesanan.create', [
            'role' => 'user',
            'menu' => 'bookings',
            'rooms' => $rooms,
            'selectedRoom' => $selectedRoom,
            'defaults' => $defaults,
            'submissionToken' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $request, BookingService $bookingService): RedirectResponse
    {
        $attributes = $request->validate([
            'submission_token' => ['required', 'uuid'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'requester_name' => ['required', 'string', 'max:100'],
            'meeting_name' => ['required', 'string', 'max:200'],
            'meeting_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
        ]);

        $result = $bookingService->submit($request->user(), $attributes);

        return redirect()
            ->route('meeting-ui.user.bookings.show', $result['booking'])
            ->with('success', $result['duplicate']
                ? 'Pengajuan ini sudah tercatat sebelumnya.'
                : 'Pengajuan berhasil dikirim dan berstatus Menunggu.');
    }

    public function show(Request $request, int $booking): View
    {
        $record = Booking::query()
            ->with(['room', 'reviewer'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($booking);

        return view('meeting-ui.petugas.riwayat.show', [
            'role' => 'user',
            'menu' => 'bookings',
            'booking' => $record,
        ]);
    }
}
