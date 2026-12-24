@extends('meeting-ui.layouts.admin')
@section('title', 'Pengajuan Pemesanan')
@section('subtitle', 'Tinjau dan kelola pengajuan pemesanan ruang rapat.')
@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Pengajuan</h2>
        </div>
        <form class="toolbar" method="get" action="{{ route('meeting-ui.admin.bookings.index') }}">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8" />
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari agenda, pemohon, atau kode" aria-label="Cari pengajuan">
            </label>
            <select class="field" name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
            </select>
            <input class="field" type="date" name="date" aria-label="Filter tanggal"
                value="{{ $filters['date'] ?? '' }}">
            <select class="field" name="room_id" aria-label="Filter ruangan">
                <option value="">Semua ruangan</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected((string) ($filters['room_id'] ?? '') === (string) $room->id)>{{ $room->name }}</option>
                @endforeach
            </select>
            <button class="btn secondary" type="submit">Filter</button>
        </form>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Agenda</th>
                        <th>Ruangan</th>
                        <th>Pemohon</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td data-label="No.">{{ $bookings->firstItem() + $loop->index }}</td>
                            <td data-label="Kode">{{ $booking->booking_code }}</td>
                            <td data-label="Agenda"><strong>{{ $booking->meeting_name }}</strong></td>
                            <td data-label="Ruangan">{{ $booking->room->name }}</td>
                            <td data-label="Pemohon">{{ $booking->requester_name }}</td>
                            <td data-label="Jadwal">{{ $booking->meeting_date->translatedFormat('d M Y') }} ·
                                {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</td>
                            <td data-label="Status"><span
                                    class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span>
                            </td>
                            <td data-label="Aksi"><a class="btn secondary"
                                    href="{{ route('meeting-ui.admin.bookings.show', $booking) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Tidak ada pengajuan yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links('meeting-ui.partials.pagination') }}
    </div>
@endsection
