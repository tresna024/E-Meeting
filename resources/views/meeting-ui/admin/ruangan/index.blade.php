@extends('meeting-ui.layouts.admin')
@section('title', 'Master Ruangan')
@section('subtitle', 'Kelola daftar ruangan, kapasitas, fasilitas, dan status operasional.')
@section('actions')
    <button class="btn" type="button" data-room-modal="create" data-room-store-url="{{ route('meeting-ui.admin.rooms.store') }}">＋ Tambah Ruangan</button>
@endsection
@section('content')
    @if ($errors->any())<p class="field-error" role="alert">Periksa kembali data ruangan pada formulir.</p>@endif
    <div class="card">
        <div class="card-head"><h2>Daftar Ruangan</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th scope="col">No.</th><th scope="col">Ruangan</th><th scope="col">Kapasitas</th><th scope="col">Lokasi</th><th scope="col">Fasilitas</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td data-label="No.">{{ $rooms->firstItem() + $loop->index }}</td>
                            <td data-label="Ruangan"><strong>{{ $room->name }}</strong></td>
                            <td data-label="Kapasitas">{{ $room->capacity }} orang</td>
                            <td data-label="Lokasi">{{ $room->location ?: '—' }}</td>
                            <td data-label="Fasilitas">{{ $room->facilities ?: '—' }}</td>
                            <td data-label="Status"><span class="status {{ $room->is_active ? 'approved' : 'rejected' }}">{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="actions" data-label="Aksi">
                                <button class="room-action" type="button" data-room-modal="detail" data-room-name="{{ $room->name }}" data-room-capacity="{{ $room->capacity }}" data-room-location="{{ $room->location }}" data-room-facilities="{{ $room->facilities }}" data-room-description="{{ $room->description }}" data-room-status="{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}" aria-label="Lihat detail {{ $room->name }}" title="Lihat Detail">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg>
                                </button>
                                <button class="room-action" type="button" data-room-modal="edit" data-room-id="{{ $room->id }}" data-room-name="{{ $room->name }}" data-room-capacity="{{ $room->capacity }}" data-room-location="{{ $room->location }}" data-room-facilities="{{ $room->facilities }}" data-room-description="{{ $room->description }}" data-room-status="{{ $room->is_active ? '1' : '0' }}" data-room-update-url="{{ route('meeting-ui.admin.rooms.update', $room) }}" aria-label="Edit {{ $room->name }}" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14 6 4 4M4 20l4.3-.9L19 8.4a2.1 2.1 0 0 0-3-3L5.3 16.1 4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                @if ($room->is_active)
                                    <button class="room-action is-danger" type="button" data-room-deactivate data-room-name="{{ $room->name }}" data-room-deactivate-url="{{ route('meeting-ui.admin.rooms.deactivate', $room) }}" aria-label="Nonaktifkan {{ $room->name }}" title="Nonaktifkan">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada data ruangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $rooms->links('meeting-ui.partials.pagination') }}
    </div>
    <dialog class="room-dialog room-dialog--form" data-room-dialog data-room-initial-mode="{{ $errors->any() ? (old('room_id') ? 'edit' : 'create') : '' }}" data-room-initial-id="{{ old('room_id') }}" aria-labelledby="roomDialogTitle">
        <form method="post" action="{{ route('meeting-ui.admin.rooms.store') }}" enctype="multipart/form-data" data-room-form>
            @csrf
            <input type="hidden" name="room_id" value="{{ old('room_id') }}">
            <input type="hidden" name="_method" value="PUT" disabled data-room-method>
            <div class="room-dialog-head">
                <div>
                    <p class="room-dialog-eyebrow" data-room-eyebrow>Kelola informasi ruangan</p>
                    <h2 id="roomDialogTitle" data-room-title>Tambah Ruangan</h2>
                </div>
                <button class="room-dialog-close" type="button" data-room-close aria-label="Tutup dialog">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="room-dialog-content" data-room-form-fields>
                <div class="room-form-grid">
                    <label class="room-form-field">
                        <span>Nama Ruangan <b>*</b></span>
                        <input name="name" type="text" maxlength="100" value="{{ old('name') }}" required>
                        @error('name')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="room-form-field">
                        <span>Kapasitas <b>*</b></span>
                        <input name="capacity" type="number" min="1" value="{{ old('capacity') }}" required>
                        @error('capacity')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="room-form-field">
                        <span>Lokasi</span>
                        <input name="location" type="text" maxlength="150" value="{{ old('location') }}">
                        @error('location')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="room-form-field">
                        <span>Status <b>*</b></span>
                        <select name="is_active" required>
                            <option value="1" @selected(old('is_active', '1') === '1')>Aktif</option>
                            <option value="0" @selected(old('is_active') === '0')>Nonaktif</option>
                        </select>
                        @error('is_active')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="room-form-field is-wide">
                        <span>Fasilitas</span>
                        <textarea name="facilities" rows="3" maxlength="2000">{{ old('facilities') }}</textarea>
                        @error('facilities')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="room-form-field is-wide">
                        <span>Deskripsi</span>
                        <textarea name="description" rows="3" maxlength="5000">{{ old('description') }}</textarea>
                        @error('description')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="room-form-field is-wide">
                        <span>Gambar Ruangan</span>
                        <input name="image" type="file" accept="image/jpeg,image/png,image/webp">
                        <small>Format JPG, PNG, atau WebP. Maksimal 5 MB.</small>
                        @error('image')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                </div>
            </div>
            <div class="room-dialog-content room-dialog-details" data-room-details hidden>
                <dl class="detail">
                    <dt>Nama Ruangan</dt><dd data-room-detail-name></dd>
                    <dt>Kapasitas</dt><dd data-room-detail-capacity></dd>
                    <dt>Lokasi</dt><dd data-room-detail-location></dd>
                    <dt>Fasilitas</dt><dd data-room-detail-facilities></dd>
                    <dt>Deskripsi</dt><dd data-room-detail-description></dd>
                    <dt>Status Operasional</dt><dd><span class="status" data-room-detail-status></span></dd>
                </dl>
            </div>
            <div class="room-dialog-actions" data-room-form-actions>
                <button class="btn secondary" type="button" data-room-close>Batal</button>
                <button class="btn" type="submit" data-room-submit>Simpan Ruangan</button>
            </div>
            <div class="room-dialog-actions" data-room-detail-actions hidden>
                <button class="btn secondary" type="button" data-room-close>Tutup</button>
            </div>
        </form>
    </dialog>
    <dialog class="room-dialog" data-room-deactivate-dialog aria-labelledby="roomDeactivateTitle">
        <form method="post" data-room-deactivate-form>
            @csrf
            @method('PATCH')
            <div class="room-dialog-head">
                <div>
                    <p class="room-dialog-eyebrow">Konfirmasi tindakan</p>
                    <h2 id="roomDeactivateTitle">Nonaktifkan Ruangan</h2>
                </div>
                <button class="room-dialog-close" type="button" data-room-deactivate-close aria-label="Tutup dialog">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="room-dialog-content">
                <p>Nonaktifkan ruangan <strong data-room-deactivate-name></strong>? Riwayat dan jadwal yang sudah ada tetap tersimpan.</p>
            </div>
            <div class="room-dialog-actions">
                <button class="btn secondary" type="button" data-room-deactivate-close>Batal</button>
                <button class="btn danger" type="submit">Nonaktifkan</button>
            </div>
        </form>
    </dialog>
@endsection
