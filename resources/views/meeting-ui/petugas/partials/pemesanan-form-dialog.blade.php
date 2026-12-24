<dialog class="room-dialog booking-request-dialog" data-booking-request-dialog
    data-booking-request-open-on-load="{{ $errors->any() && old('submission_token') ? 'true' : 'false' }}"
    aria-labelledby="bookingRequestTitle">
    <form method="post" action="{{ route('meeting-ui.user.bookings.store') }}" data-booking-request-form>
        @csrf
        <input type="hidden" name="submission_token" value="{{ old('submission_token', $submissionToken) }}">
        <div class="room-dialog-head">
            <div>
                <p class="room-dialog-eyebrow">Pengajuan baru</p>
                <h2 id="bookingRequestTitle">Ajukan Pemesanan</h2>
            </div>
            <button class="room-dialog-close" type="button" data-booking-request-close aria-label="Tutup formulir">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
        <div class="room-dialog-content">
            @if ($errors->any() && old('submission_token'))
                <p class="field-error" role="alert">{{ $errors->first() }}</p>
            @endif
            @if ($bookingRooms->isEmpty())
                <p class="field-error" role="status">Belum ada ruangan aktif yang dapat dipesan.</p>
            @endif
            <div class="room-form-grid">
                <label class="room-form-field">
                    <span>Nama Pemohon <b>*</b></span>
                    <input name="requester_name" type="text" maxlength="100"
                        value="{{ old('requester_name', auth()->user()->name) }}" required>
                    @error('requester_name')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="room-form-field">
                    <span>Agenda Rapat <b>*</b></span>
                    <input name="meeting_name" type="text" maxlength="200" value="{{ old('meeting_name') }}" required>
                    @error('meeting_name')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="room-form-field">
                    <span>Ruangan <b>*</b></span>
                    <select name="room_id" required>
                        <option value="">Pilih ruangan</option>
                        @foreach ($bookingRooms as $room)
                            <option value="{{ $room->id }}" @selected((string) old('room_id', $bookingSelectedRoom) === (string) $room->id)>
                                {{ $room->name }} (kapasitas {{ $room->capacity }})
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="room-form-field">
                    <span>Tanggal Rapat <b>*</b></span>
                    <input name="meeting_date" type="date" min="{{ today()->toDateString() }}"
                        value="{{ old('meeting_date', $bookingDefaults['meeting_date'] ?? '') }}" required>
                    @error('meeting_date')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="room-form-field">
                    <span>Jam Mulai <b>*</b></span>
                    <input name="start_time" type="time"
                        value="{{ old('start_time', $bookingDefaults['start_time'] ?? '') }}" required>
                    @error('start_time')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="room-form-field">
                    <span>Jam Selesai <b>*</b></span>
                    <input name="end_time" type="time"
                        value="{{ old('end_time', $bookingDefaults['end_time'] ?? '') }}" required>
                    @error('end_time')<small class="field-error">{{ $message }}</small>@enderror
                </label>
            </div>
        </div>
        <div class="room-dialog-actions">
            <button class="btn secondary" type="button" data-booking-request-close>Batal</button>
            <button class="btn" type="submit" @disabled($bookingRooms->isEmpty())>Kirim Pengajuan</button>
        </div>
    </form>
</dialog>
