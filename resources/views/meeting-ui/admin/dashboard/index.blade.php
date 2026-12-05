@extends('meeting-ui.layouts.admin')
@section('title', 'Dashboard Admin')
@section('subtitle', 'Pantau pengajuan, ruangan, dan jadwal resmi.')
@section('actions')
@endsection
@section('content')
    <div class="stats stats--three">
        <div class="stat"><div><span class="muted">Rapat Hari Ini</span><strong>{{ $todayMeetingCount }}</strong><small>Jadwal resmi</small></div><div class="stat-icon">▦</div></div>
        <div class="stat"><div><span class="muted">Menunggu Approval</span><strong>{{ $bookingCounts['pending'] }}</strong><small>Perlu ditinjau</small></div><div class="stat-icon">◷</div></div>
        <div class="stat"><div><span class="muted">Ruangan Aktif</span><strong>{{ $activeRoomCount }}</strong><small>{{ $roomCount }} ruangan terdaftar</small></div><div class="stat-icon">▣</div></div>
    </div>

    <section class="calendar-page" id="meetingCalendar" data-calendar-today="{{ today()->toDateString() }}" aria-labelledby="calendarHeading">
        <div class="calendar-page-heading">
            <div><h2 id="calendarHeading">Kalender Jadwal Resmi</h2><p>Hanya pengajuan yang telah disetujui ditampilkan.</p></div>
            <a class="btn" href="{{ route('meeting-ui.admin.schedules.index') }}">Kelola Jadwal</a>
        </div>
        <div class="calendar-shell">
            <div class="calendar-controls">
                <div class="calendar-period-controls">
                    <button class="calendar-icon-button" type="button" data-calendar-previous aria-label="Periode sebelumnya" title="Periode sebelumnya"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    <h3 class="calendar-period" data-calendar-period aria-live="polite"></h3>
                    <button class="calendar-icon-button" type="button" data-calendar-next aria-label="Periode berikutnya" title="Periode berikutnya"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    <button class="btn secondary calendar-today" type="button" data-calendar-today>Hari Ini</button>
                </div>
                <div class="calendar-view-switch" role="group" aria-label="Tampilan kalender">
                    <button type="button" data-calendar-view="month" aria-pressed="true">Bulan</button>
                    <button type="button" data-calendar-view="week" aria-pressed="false">Minggu</button>
                    <button type="button" data-calendar-view="day" aria-pressed="false">Hari</button>
                </div>
            </div>
            <div class="calendar-filters">
                <label><span class="sr-only">Filter ruangan</span><select class="field" data-calendar-room><option value="">Semua Ruangan</option>@foreach ($rooms as $room)<option value="{{ $room->name }}">{{ $room->name }}</option>@endforeach</select></label>
                <label><span class="sr-only">Filter status</span><select class="field" data-calendar-status><option value="">Semua status</option><option value="approved">Disetujui</option></select></label>
                <label class="topbar-search calendar-search">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input type="search" data-calendar-search placeholder="Cari agenda atau pemohon..." aria-label="Cari agenda atau pemohon">
                </label>
            </div>
            <div class="calendar-grid-container" data-calendar-grid></div>
            <div class="calendar-agenda-mobile" data-calendar-agenda aria-live="polite"></div>
            <div class="calendar-legend" aria-label="Legenda status jadwal"><span><i class="legend-dot approved"></i>Disetujui</span></div>
        </div>
    </section>

    <script type="application/json" id="calendarEvents">@json($calendarMeetings)</script>

    <dialog class="calendar-dialog" data-calendar-detail aria-labelledby="calendarDetailTitle">
        <div class="calendar-dialog-head">
            <div><p class="calendar-dialog-eyebrow">Jadwal resmi</p><h2 id="calendarDetailTitle" data-detail-title></h2></div>
            <button class="calendar-icon-button" type="button" data-calendar-close aria-label="Tutup detail"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
        </div>
        <div class="calendar-dialog-body">
            <span class="status" data-detail-status></span>
            <dl class="calendar-detail-list"><dt>Tanggal</dt><dd data-detail-date></dd><dt>Waktu (WIB)</dt><dd data-detail-time></dd><dt>Ruangan</dt><dd data-detail-room></dd><dt>Pemohon</dt><dd data-detail-organizer></dd><dt>Peserta</dt><dd data-detail-attendees></dd><dt>Catatan</dt><dd data-detail-notes></dd></dl>
        </div>
        <div class="calendar-dialog-actions"><button class="btn secondary" type="button" data-calendar-close>Tutup</button></div>
    </dialog>

    <div class="card">
        <div class="card-head"><h2>Pengajuan Terbaru</h2><a class="text-link" href="{{ route('meeting-ui.admin.bookings.index') }}">Lihat semua →</a></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Kode</th><th>Agenda</th><th>Pemohon</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr><td><a href="{{ route('meeting-ui.admin.bookings.show', $booking) }}">{{ $booking->booking_code }}</a></td><td>{{ $booking->meeting_name }}</td><td>{{ $booking->requester_name }}</td><td>{{ $booking->meeting_date->translatedFormat('d M Y') }}</td><td><span class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span></td></tr>
                    @empty
                        <tr><td colspan="5">Belum ada pengajuan pemesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('meeting-ui/calendar.js') }}" defer></script>
    @endpush
@endsection
