@extends('meeting-ui.layouts.petugas')
@section('title', 'Daftar Ruangan')
@section('subtitle', 'Temukan ruangan dan periksa ketersediaan berdasarkan jadwal resmi.')
@section('actions')
    <a class="btn secondary" href="{{ route('meeting-ui.user.schedules.index') }}">Lihat Jadwal Rapat</a>
@endsection
@section('content')
    <div class="card">
        <div class="card-head"><h2>Cari Ketersediaan</h2></div>
        <form class="toolbar" method="get" action="{{ route('meeting-ui.user.rooms.index') }}">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, lokasi, atau fasilitas" aria-label="Cari ruangan">
            </label>
            <label><span class="sr-only">Tanggal rapat</span><input class="field" type="date" name="date" min="{{ today()->toDateString() }}" value="{{ $filters['date'] ?? '' }}"></label>
            <label><span class="sr-only">Jam mulai</span><input class="field" type="time" name="start_time" value="{{ $filters['start_time'] ?? '' }}"></label>
            <label><span class="sr-only">Jam selesai</span><input class="field" type="time" name="end_time" value="{{ $filters['end_time'] ?? '' }}"></label>
            <button class="btn" type="submit">Cari Ruangan</button>
            <a class="btn secondary" href="{{ route('meeting-ui.user.rooms.index') }}">Reset</a>
        </form>
        @if ($errors->any())<div class="card-body"><p class="field-error" role="alert">{{ $errors->first() }}</p></div>@endif
    </div>

    <div class="card">
        <div class="card-head"><h2>Ruangan Aktif</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nama Ruangan</th><th>Kapasitas</th><th>Lokasi</th><th>Fasilitas</th><th>Ketersediaan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($rooms as $room)
                        @php($isBusy = $hasAvailabilitySearch && $busyRoomIds->contains($room->id))
                        <tr>
                            <td><strong>{{ $room->name }}</strong></td>
                            <td>{{ $room->capacity }} orang</td>
                            <td>{{ $room->location ?: '—' }}</td>
                            <td>{{ $room->facilities ?: '—' }}</td>
                            <td>
                                @if (! $hasAvailabilitySearch)
                                    <span class="muted">Tentukan waktu</span>
                                @else
                                    <span class="status {{ $isBusy ? 'rejected' : 'approved' }}">{{ $isBusy ? 'Terpakai' : 'Tersedia' }}</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn secondary" href="{{ route('meeting-ui.user.rooms.show', ['room' => $room, 'date' => $filters['date'] ?? today()->toDateString()]) }}">Detail</a>
                                @if (! $isBusy)
                                    <a class="btn" href="{{ route('meeting-ui.user.bookings.create', array_filter(['room_id' => $room->id, 'meeting_date' => $filters['date'] ?? null, 'start_time' => $filters['start_time'] ?? null, 'end_time' => $filters['end_time'] ?? null])) }}">Pesan</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada ruangan aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $rooms->links() }}</div>
    </div>
@endsection
