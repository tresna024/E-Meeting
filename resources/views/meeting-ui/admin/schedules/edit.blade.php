@extends('meeting-ui.layouts.admin')
@section('title', 'Ubah Jadwal Resmi')
@section('subtitle', 'Perubahan jadwal diperiksa kembali terhadap seluruh jadwal resmi.')
@section('content')
    @if ($errors->any())<p class="notice error" role="alert">{{ $errors->first() }}</p>@endif
    <div class="card">
        <div class="card-head"><h2>{{ $booking->booking_code }}</h2></div>
        <div class="card-body">
            <form method="post" action="{{ route('meeting-ui.admin.schedules.update', $booking) }}">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-field"><label for="meeting_name">Agenda</label><input id="meeting_name" name="meeting_name" value="{{ old('meeting_name', $booking->meeting_name) }}" maxlength="200" required>@error('meeting_name')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-field"><label for="room_id">Ruangan</label><select id="room_id" name="room_id" required>@foreach ($rooms as $room)<option value="{{ $room->id }}" @selected((string) old('room_id', $booking->room_id) === (string) $room->id)>{{ $room->name }}{{ $room->is_active ? '' : ' (nonaktif)' }}</option>@endforeach</select>@error('room_id')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-field"><label for="meeting_date">Tanggal</label><input id="meeting_date" name="meeting_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('meeting_date', $booking->meeting_date->format('Y-m-d')) }}" required></div>
                    <div class="form-field"><label for="start_time">Jam mulai</label><input id="start_time" name="start_time" type="time" value="{{ old('start_time', substr($booking->start_time, 0, 5)) }}" required></div>
                    <div class="form-field"><label for="end_time">Jam selesai</label><input id="end_time" name="end_time" type="time" value="{{ old('end_time', substr($booking->end_time, 0, 5)) }}" required></div>
                </div>
                <div class="form-actions"><a class="btn secondary" href="{{ route('meeting-ui.admin.schedules.index') }}">Batal</a><button class="btn" type="submit">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
@endsection
