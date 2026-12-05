@extends('meeting-ui.layouts.admin')
@section('title', 'Master Ruangan')
@section('subtitle', 'Kelola daftar ruangan, kapasitas, fasilitas, dan status operasional.')
@section('actions')
    <a class="btn" href="{{ route('meeting-ui.admin.rooms.create') }}">＋ Tambah Ruangan</a>
@endsection
@section('content')
    @if (session('success'))<p class="notice success" role="status">{{ session('success') }}</p>@endif
    <div class="card">
        <div class="card-head"><h2>Daftar Ruangan</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Ruangan</th><th>Kapasitas</th><th>Lokasi</th><th>Fasilitas</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td><strong>{{ $room->name }}</strong></td>
                            <td>{{ $room->capacity }} orang</td>
                            <td>{{ $room->location ?: '—' }}</td>
                            <td>{{ $room->facilities ?: '—' }}</td>
                            <td><span class="status {{ $room->is_active ? 'approved' : 'rejected' }}">{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="actions">
                                <a class="room-action" href="{{ route('meeting-ui.admin.rooms.edit', $room) }}" aria-label="Edit {{ $room->name }}" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14 6 4 4M4 20l4.3-.9L19 8.4a2.1 2.1 0 0 0-3-3L5.3 16.1 4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </a>
                                @if ($room->is_active)
                                    <form method="post" action="{{ route('meeting-ui.admin.rooms.deactivate', $room) }}" onsubmit="return confirm('Nonaktifkan ruangan ini? Riwayat dan jadwal yang sudah ada tetap tersimpan.')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="room-action is-danger" type="submit" aria-label="Nonaktifkan {{ $room->name }}" title="Nonaktifkan">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada data ruangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $rooms->links() }}</div>
    </div>
@endsection
