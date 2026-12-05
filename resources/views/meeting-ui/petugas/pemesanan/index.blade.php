@extends('meeting-ui.layouts.petugas')
@section('title', 'Pemesanan Saya')
@section('subtitle', 'Pantau status seluruh pengajuan pemesanan Anda.')
@section('actions')
    <a class="btn" href="{{ route('meeting-ui.user.bookings.create') }}">＋ Ajukan Pemesanan</a>
@endsection
@section('content')
    @if (session('success'))<p class="notice success" role="status">{{ session('success') }}</p>@endif
    <div class="card">
        <div class="card-head"><h2>Daftar Pengajuan</h2></div>
        <form class="toolbar" method="get" action="{{ route('meeting-ui.user.bookings.index') }}">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari agenda, ruangan, atau kode" aria-label="Cari pemesanan">
            </label>
            <select class="field" name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
            </select>
            <button class="btn secondary" type="submit">Filter</button>
        </form>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Kode</th><th>Agenda</th><th>Ruangan</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_code }}</td>
                            <td><strong>{{ $booking->meeting_name }}</strong></td>
                            <td>{{ $booking->room->name }}</td>
                            <td>{{ $booking->meeting_date->translatedFormat('d M Y') }} · {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</td>
                            <td><span class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span></td>
                            <td><a class="btn secondary" href="{{ route('meeting-ui.user.bookings.show', $booking) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada pengajuan pemesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $bookings->links() }}</div>
    </div>
@endsection
