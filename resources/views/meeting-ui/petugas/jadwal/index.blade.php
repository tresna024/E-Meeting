@extends('meeting-ui.layouts.petugas')
@section('title', 'Daftar Ruangan')
@section('subtitle', 'Temukan ruangan dan periksa ketersediaan berdasarkan jadwal resmi.')
@section('actions')
    <a class="btn secondary" href="{{ route('meeting-ui.user.schedules.index') }}">Lihat Jadwal Rapat</a>
@endsection
@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Cari Ketersediaan</h2>
        </div>
        <form class="toolbar" method="get" action="{{ route('meeting-ui.user.rooms.index') }}">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8" />
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari nama, lokasi, atau fasilitas" aria-label="Cari ruangan">
            </label>
            <label><span class="sr-only">Tanggal rapat</span><input class="field" type="date" name="date"
                    min="{{ today()->toDateString() }}" value="{{ $filters['date'] ?? '' }}"></label>
            <label><span class="sr-only">Jam mulai</span><input class="field" type="time" name="start_time"
                    value="{{ $filters['start_time'] ?? '' }}"></label>
            <label><span class="sr-only">Jam selesai</span><input class="field" type="time" name="end_time"
                    value="{{ $filters['end_time'] ?? '' }}"></label>
            <button class="btn" type="submit">Cari Ruangan</button>
            <a class="btn secondary" href="{{ route('meeting-ui.user.rooms.index') }}">Reset</a>
        </form>
        @if ($errors->any())
            <div class="card-body">
                <p class="field-error" role="alert">{{ $errors->first() }}</p>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Ruangan Aktif</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama Ruangan</th>
                        <th scope="col">Kapasitas</th>
                        <th scope="col">Lokasi</th>
                        <th scope="col">Fasilitas</th>
                        <th scope="col">Ketersediaan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        @php($isBusy = $hasAvailabilitySearch && $busyRoomIds->contains($room->id))
                        <tr>
                            <td data-label="No.">{{ $rooms->firstItem() + $loop->index }}</td>
                            <td data-label="Nama ruangan"><strong>{{ $room->name }}</strong></td>
                            <td data-label="Kapasitas">{{ $room->capacity }} orang</td>
                            <td data-label="Lokasi">{{ $room->location ?: '—' }}</td>
                            <td data-label="Fasilitas">{{ $room->facilities ?: '—' }}</td>
                            <td data-label="Ketersediaan">
                                @if (!$hasAvailabilitySearch)
                                    <span class="muted">Tentukan waktu</span>
                                @else
                                    <span
                                        class="status {{ $isBusy ? 'rejected' : 'approved' }}">{{ $isBusy ? 'Terpakai' : 'Tersedia' }}</span>
                                @endif
                            </td>
                            <td data-label="Aksi">
                                <div class="actions">
                                    <button class="room-action" type="button" data-room-detail-open
                                        data-room-name="{{ $room->name }}" data-room-capacity="{{ $room->capacity }}"
                                        data-room-location="{{ $room->location }}" data-room-facilities="{{ $room->facilities }}"
                                        data-room-description="{{ $room->description }}"
                                        data-room-availability="{{ !$hasAvailabilitySearch ? 'Tentukan waktu' : ($isBusy ? 'Terpakai' : 'Tersedia') }}"
                                        data-room-status-class="{{ !$hasAvailabilitySearch ? 'repair' : ($isBusy ? 'rejected' : 'approved') }}"
                                        data-room-schedules="{{ $roomSchedules->get($room->id, collect())->toJson() }}"
                                        data-room-schedule-url="{{ route('meeting-ui.user.schedules.index', ['room_id' => $room->id]) }}"
                                        aria-label="Detail {{ $room->name }}" title="Lihat Detail">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"
                                                stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                            <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8" />
                                        </svg>
                                    </button>
                                    @if (!$isBusy)
                                        <button class="room-action" type="button" data-booking-request-open
                                            data-booking-room-id="{{ $room->id }}"
                                            data-booking-date="{{ $filters['date'] ?? '' }}"
                                            data-booking-start-time="{{ $filters['start_time'] ?? '' }}"
                                            data-booking-end-time="{{ $filters['end_time'] ?? '' }}"
                                            aria-label="Pesan {{ $room->name }}" title="Ajukan Pemesanan">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                                <rect x="3.5" y="5" width="17" height="16" rx="2"
                                                    stroke="currentColor" stroke-width="1.8" />
                                                <path d="M8 3v4m8-4v4M3.5 10h17M12 13v5m-2.5-2.5h5"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada ruangan aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $rooms->links('meeting-ui.partials.pagination') }}
    </div>
    <dialog class="room-dialog" data-room-information-dialog aria-labelledby="roomInformationTitle">
        <div class="room-dialog-head">
            <div>
                <p class="room-dialog-eyebrow">Informasi ruangan</p>
                <h2 id="roomInformationTitle" data-room-information-name></h2>
            </div>
            <button class="room-dialog-close" type="button" data-room-information-close aria-label="Tutup detail">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
        <div class="room-dialog-content room-dialog-details">
            <dl class="detail">
                <dt>Kapasitas</dt><dd data-room-information-capacity></dd>
                <dt>Lokasi</dt><dd data-room-information-location></dd>
                <dt>Fasilitas</dt><dd data-room-information-facilities></dd>
                <dt>Deskripsi</dt><dd data-room-information-description></dd>
                <dt>Ketersediaan</dt><dd><span class="status" data-room-information-availability></span></dd>
            </dl>
        </div>
        <section class="room-dialog-content room-schedule-section" aria-labelledby="roomScheduleHeading">
            <div class="room-schedule-heading">
                <h3 id="roomScheduleHeading">Jadwal Rapat Mendatang</h3>
                <span>5 jadwal terdekat</span>
            </div>
            <ol class="room-schedule-list" data-room-schedule-list hidden></ol>
            <p class="muted" data-room-schedules-empty hidden>Belum ada jadwal resmi mendatang untuk ruangan ini.</p>
            <a class="room-schedule-all" data-room-schedule-all href="#">Lihat semua jadwal ruangan</a>
        </section>
        <div class="room-dialog-actions">
            <button class="btn secondary" type="button" data-room-information-close>Tutup</button>
        </div>
    </dialog>
    @include('meeting-ui.petugas.partials.pemesanan-form-dialog')
@endsection
