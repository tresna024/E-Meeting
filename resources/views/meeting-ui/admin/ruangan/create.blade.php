@extends('meeting-ui.layouts.admin')
@section('title', 'Tambah Ruangan')
@section('subtitle', 'Lengkapi informasi ruangan baru.')
@section('content')
    <div class="card">
        <div class="card-head"><h2>Informasi Ruangan</h2></div>
        <div class="card-body">
            <form method="post" action="{{ route('meeting-ui.admin.rooms.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-field"><label for="name">Nama ruangan</label><input id="name" name="name" value="{{ old('name') }}" maxlength="100" required>@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-field"><label for="capacity">Kapasitas</label><input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity') }}" required>@error('capacity')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-field"><label for="location">Lokasi</label><input id="location" name="location" value="{{ old('location') }}" maxlength="150"></div>
                    <div class="form-field"><label for="is_active">Status</label><select id="is_active" name="is_active" required><option value="1" @selected(old('is_active', '1') === '1')>Aktif</option><option value="0" @selected(old('is_active') === '0')>Nonaktif</option></select></div>
                    <div class="form-field span-2"><label for="facilities">Fasilitas</label><textarea id="facilities" name="facilities" maxlength="2000">{{ old('facilities') }}</textarea></div>
                    <div class="form-field span-2"><label for="description">Deskripsi</label><textarea id="description" name="description" maxlength="5000">{{ old('description') }}</textarea></div>
                    <div class="form-field span-2"><label for="image">Gambar ruangan</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"><small>Format JPG, PNG, atau WebP. Maksimal 5 MB.</small>@error('image')<small class="field-error">{{ $message }}</small>@enderror</div>
                </div>
                @if ($errors->any())<p class="field-error" role="alert">Periksa kembali data ruangan.</p>@endif
                <div class="form-actions"><a class="btn secondary" href="{{ route('meeting-ui.admin.rooms.index') }}">Batal</a><button class="btn" type="submit">Simpan Ruangan</button></div>
            </form>
        </div>
    </div>
@endsection
