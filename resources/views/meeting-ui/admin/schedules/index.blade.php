@extends('meeting-ui.layouts.admin')
@section('title', 'Jadwal Resmi')
@section('subtitle', 'Kelola jadwal yang terbentuk dari pengajuan disetujui.')
@section('content')
    @if (session('success'))<p class="notice success" role="status">{{ session('success') }}</p>@endif
    @if ($errors->any())<p class="notice error" role="alert">{{ $errors->first() }}</p>@endif
    <div class="card">
        <div class="card-head"><h2>Filter Jadwal</h2></div>
        <form class="toolbar" method="get" action="{{ route('meeting-ui.admin.schedules.index') }}">
            <label><span class="sr-only">Tanggal</span><input class="field" type="date" name="date" value="{{ $filters['date'] ?? '' }}"></label>
            <label>
                <span class="sr-only">Ruangan</span>
                <select class="field" name="room_id">
                    <option value="">Semua ruangan</option>
                    @foreach ($rooms as $room)<option value="{{ $room->id }}" @selected((string) ($filters['room_id'] ?? '') === (string) $room->id)>{{ $room->name }}</option>@endforeach
                </select>
            </label>
            <button class="btn" type="submit">Filter</button>
            <a class="btn secondary" href="{{ route('meeting-ui.admin.schedules.index') }}">Reset</a>
        </form>
    </div>
    <div class="card">
        <div class="card-head"><h2>Daftar Jadwal Resmi</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Tanggal</th><th>Waktu</th><th>Agenda</th><th>Ruangan</th><th>Pemohon</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->booking->meeting_date->translatedFormat('d M Y') }}</td>
                            <td>{{ substr($schedule->booking->start_time, 0, 5) }}–{{ substr($schedule->booking->end_time, 0, 5) }}</td>
                            <td>{{ $schedule->booking->meeting_name }}</td>
                            <td>{{ $schedule->booking->room->name }}</td>
                            <td>{{ $schedule->booking->requester_name }}</td>
                            <td><a class="btn secondary" href="{{ route('meeting-ui.admin.schedules.edit', $schedule->booking) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada jadwal resmi yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
