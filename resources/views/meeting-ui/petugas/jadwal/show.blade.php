@extends('meeting-ui.layouts.petugas')
@section('title', 'Detail Ruangan')
@section('subtitle', 'Informasi fasilitas dan jadwal resmi ruangan.')
@section('actions')
    <a class="btn" href="{{ route('meeting-ui.user.bookings.create', ['room_id' => $room->id, 'meeting_date' => $date]) }}">Ajukan Pemesanan</a>
@endsection
@section('content')
    <div class="card">
        <div class="card-head"><h2>{{ $room->name }}</h2></div>
        <div class="card-body">
            <dl class="detail">
                <dt>Kapasitas</dt><dd>{{ $room->capacity }} orang</dd>
                <dt>Lokasi</dt><dd>{{ $room->location ?: '—' }}</dd>
                <dt>Fasilitas</dt><dd>{{ $room->facilities ?: '—' }}</dd>
                <dt>Deskripsi</dt><dd>{{ $room->description ?: '—' }}</dd>
            </dl>
        </div>
    </div>
    <div class="card">
        <div class="card-head"><h2>Jadwal {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d F Y') }}</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>No.</th><th>Waktu</th><th>Agenda</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td data-label="No.">{{ $schedules->firstItem() + $loop->index }}</td>
                            <td data-label="Waktu">{{ substr($schedule->booking->start_time, 0, 5) }}–{{ substr($schedule->booking->end_time, 0, 5) }}</td>
                            <td data-label="Agenda">{{ $schedule->booking->meeting_name }}</td>
                            <td data-label="Status"><span class="status approved">Disetujui</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada jadwal resmi pada tanggal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $schedules->links('meeting-ui.partials.pagination') }}
    </div>
@endsection
