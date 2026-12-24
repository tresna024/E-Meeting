@extends('meeting-ui.layouts.petugas')
@section('title', 'Ajukan Pemesanan')
@section('subtitle', 'Lengkapi detail rapat untuk mengirim pengajuan kepada administrator.')
@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Informasi Pemesanan</h2>
        </div>
        <div class="card-body">
            <form method="post" action="{{ route('meeting-ui.user.bookings.store') }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
                <div class="form-grid">
                    <div class="form-field">
                        <label for="requester_name">Nama pemohon</label>
                        <input id="requester_name" name="requester_name"
                            value="{{ old('requester_name', auth()->user()->name) }}" maxlength="100" required>
                        @error('requester_name')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="meeting_name">Agenda rapat</label>
                        <input id="meeting_name" name="meeting_name" value="{{ old('meeting_name') }}" maxlength="200"
                            required>
                        @error('meeting_name')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="room_id">Ruangan</label>
                        <select id="room_id" name="room_id" required>
                            <option value="">Pilih ruangan</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected((string) old('room_id', $selectedRoom) === (string) $room->id)>
                                    {{ $room->name }} (kapasitas {{ $room->capacity }})
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="meeting_date">Tanggal rapat</label>
                        <input id="meeting_date" name="meeting_date" type="date" min="{{ today()->toDateString() }}"
                            value="{{ old('meeting_date', $defaults['meeting_date'] ?? '') }}" required>
                        @error('meeting_date')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="start_time">Jam mulai</label>
                        <input id="start_time" name="start_time" type="time"
                            value="{{ old('start_time', $defaults['start_time'] ?? '') }}" required>
                        @error('start_time')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="end_time">Jam selesai</label>
                        <input id="end_time" name="end_time" type="time"
                            value="{{ old('end_time', $defaults['end_time'] ?? '') }}" required>
                        @error('end_time')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                @error('submission_token')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
                <div class="form-actions">
                    <a class="btn secondary" href="{{ route('meeting-ui.user.rooms.index') }}">Batal</a>
                    <button class="btn" type="submit">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
