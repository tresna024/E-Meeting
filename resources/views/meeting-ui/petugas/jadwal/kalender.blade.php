@extends('meeting-ui.layouts.petugas')
@section('title', 'Jadwal Rapat')
@section('subtitle', 'Lihat seluruh jadwal resmi yang telah disetujui.')
@section('content')
    <div class="card">
        <div class="card-head"><h2>Filter Jadwal</h2></div>
        <form class="toolbar" method="get" action="{{ route('meeting-ui.user.schedules.index') }}">
            <label><span class="sr-only">Tanggal</span><input class="field" type="date" name="date" value="{{ $filters['date'] ?? '' }}"></label>
            <label>
                <span class="sr-only">Ruangan</span>
                <select class="field" name="room_id">
                    <option value="">Semua ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected((string) ($filters['room_id'] ?? '') === (string) $room->id)>{{ $room->name }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn" type="submit">Terapkan</button>
            <a class="btn secondary" href="{{ route('meeting-ui.user.schedules.index') }}">Reset</a>
        </form>
    </div>
    <div class="card">
        <div class="card-head"><h2>Jadwal Resmi</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>No.</th><th>Tanggal</th><th>Waktu</th><th>Agenda</th><th>Ruangan</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td data-label="No.">{{ $schedules->firstItem() + $loop->index }}</td>
                            <td data-label="Tanggal">{{ $schedule->booking->meeting_date->translatedFormat('d F Y') }}</td>
                            <td data-label="Waktu">{{ substr($schedule->booking->start_time, 0, 5) }}–{{ substr($schedule->booking->end_time, 0, 5) }}</td>
                            <td data-label="Agenda">{{ $schedule->booking->meeting_name }}</td>
                            <td data-label="Ruangan">{{ $schedule->booking->room->name }}</td>
                            <td data-label="Status"><span class="status approved">Disetujui</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Tidak ada jadwal resmi yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $schedules->links('meeting-ui.partials.pagination') }}
    </div>
@endsection
