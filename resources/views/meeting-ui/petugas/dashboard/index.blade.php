@extends('meeting-ui.layouts.petugas')
@section('title', 'Dashboard')
@section('subtitle', 'Pantau pengajuan dan jadwal rapat resmi.')
@section('actions')
    <a class="btn" href="{{ route('meeting-ui.user.bookings.create') }}">＋ Ajukan Pemesanan</a>
@endsection
@section('content')
    <div class="stats">
        <div class="stat"><div><span class="muted">Total Pengajuan</span><strong>{{ array_sum($bookingCounts) }}</strong><small>Semua status</small></div><div class="stat-icon">▤</div></div>
        <div class="stat"><div><span class="muted">Menunggu</span><strong>{{ $bookingCounts['pending'] }}</strong><small>Sedang ditinjau</small></div><div class="stat-icon">◷</div></div>
        <div class="stat"><div><span class="muted">Disetujui</span><strong>{{ $bookingCounts['approved'] }}</strong><small>Jadwal resmi</small></div><div class="stat-icon">✓</div></div>
        <div class="stat"><div><span class="muted">Ditolak</span><strong>{{ $bookingCounts['rejected'] }}</strong><small>Lihat alasan penolakan</small></div><div class="stat-icon">!</div></div>
    </div>
    <div class="grid">
        <div class="card">
            <div class="card-head"><h2>Pemesanan Saya</h2><a class="text-link" href="{{ route('meeting-ui.user.bookings.index') }}">Lihat semua →</a></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Agenda</th><th>Ruangan</th><th>Jadwal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                            <tr>
                                <td><strong>{{ $booking->meeting_name }}</strong></td>
                                <td>{{ $booking->room->name }}</td>
                                <td>{{ $booking->meeting_date->translatedFormat('d M Y') }} · {{ substr($booking->start_time, 0, 5) }}</td>
                                <td><span class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span></td>
                                <td><a class="btn secondary" href="{{ route('meeting-ui.user.bookings.show', $booking) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Anda belum memiliki pengajuan. <a href="{{ route('meeting-ui.user.rooms.index') }}">Cari ruangan</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-head"><h2>Jadwal Mendatang</h2><a class="text-link" href="{{ route('meeting-ui.user.schedules.index') }}">Lihat jadwal →</a></div>
            <div class="card-body">
                @forelse ($upcomingSchedules as $schedule)
                    <div class="timeline-item">
                        <strong>{{ $schedule->booking->meeting_name }}</strong>
                        <small>{{ $schedule->booking->meeting_date->translatedFormat('d M Y') }} · {{ substr($schedule->booking->start_time, 0, 5) }}–{{ substr($schedule->booking->end_time, 0, 5) }} · {{ $schedule->booking->room->name }}</small>
                    </div>
                @empty
                    <p class="muted">Belum ada jadwal mendatang yang disetujui.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
