@extends('meeting-ui.layouts.petugas')
@section('title', 'Beranda')
@section('subtitle', 'Atur ruang, jadwal, dan kolaborasi tim Anda.')
@section('content')
    @php($nextSchedule = $upcomingSchedules->first())
    <div class="user-landing">
        <section class="user-hero" aria-labelledby="userHeroTitle">
            <div class="user-hero-copy">
                <p class="user-hero-eyebrow"><span></span> WORKSPACE MANAGEMENT</p>
                <h1 id="userHeroTitle">Rapat yang lebih terarah, dimulai dari ruang yang tepat.</h1>
                <p class="user-hero-description">
                    Atur jadwal, temukan ruang yang tepat, dan satukan setiap kolaborasi dalam satu pengalaman.
                </p>
                <div class="user-hero-actions">
                    <a class="user-primary-link" href="{{ route('meeting-ui.user.rooms.index') }}">
                        Jelajahi ruangan
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                    <a class="user-secondary-link" href="{{ route('meeting-ui.user.schedules.index') }}">Lihat jadwal rapat</a>
                </div>
                <div class="user-hero-points">
                    <span><i></i> Ruang sesuai kebutuhan</span>
                    <span><i></i> Jadwal yang transparan</span>
                </div>
            </div>

            <aside class="user-next-card" aria-label="Jadwal terdekat">
                <div class="user-next-card-top">
                    <span class="user-next-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="16" rx="2.5" stroke="currentColor"
                                stroke-width="1.7" />
                            <path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="user-next-status"><i></i> JADWAL RESMI</span>
                </div>
                <p class="user-next-label">AGENDA TERDEKAT</p>
                @if ($nextSchedule)
                    <h2>{{ $nextSchedule->booking->meeting_name }}</h2>
                    <p class="user-next-room">{{ $nextSchedule->booking->room->name }}</p>
                    <div class="user-next-meta">
                        <span>{{ $nextSchedule->booking->meeting_date->translatedFormat('d M Y') }}</span>
                        <span>{{ substr($nextSchedule->booking->start_time, 0, 5) }}–{{ substr($nextSchedule->booking->end_time, 0, 5) }}</span>
                    </div>
                    <a href="{{ route('meeting-ui.user.schedules.index') }}">Lihat semua jadwal <span aria-hidden="true">→</span></a>
                @else
                    <h2>Ruang untuk ide berikutnya.</h2>
                    <p class="user-next-room">Jadwal rapat yang disetujui akan tampil di sini.</p>
                    <div class="user-next-meta">
                        <span>Mulai dengan memilih ruang</span>
                    </div>
                    <a href="{{ route('meeting-ui.user.rooms.index') }}">Temukan ruangan <span aria-hidden="true">→</span></a>
                @endif
                <span class="user-next-decoration" aria-hidden="true"></span>
            </aside>
        </section>

        <section class="user-quick-links" aria-label="Akses cepat">
            <a class="user-quick-link" href="{{ route('meeting-ui.user.rooms.index') }}">
                <span class="user-quick-icon user-quick-icon--blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16M2 21h20M9 21v-4h6v4M8 7h1m6 0h1M8 11h1m6 0h1"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <span><strong>Temukan ruang</strong><small>Jelajahi fasilitas dan kapasitasnya</small></span>
                <span class="user-quick-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="user-quick-link" href="{{ route('meeting-ui.user.schedules.index') }}">
                <span class="user-quick-icon user-quick-icon--violet" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7" />
                        <path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" />
                    </svg>
                </span>
                <span><strong>Cek jadwal</strong><small>Lihat agenda resmi yang akan datang</small></span>
                <span class="user-quick-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="user-quick-link" href="{{ route('meeting-ui.user.bookings.index') }}">
                <span class="user-quick-icon user-quick-icon--green" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M8 4h-2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                        <path d="M9 3h6v4H9zM8 13h8m-8 4h5" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <span><strong>Pantau pengajuan</strong><small>Periksa status pemesanan Anda</small></span>
                <span class="user-quick-arrow" aria-hidden="true">↗</span>
            </a>
        </section>

        <section class="user-activity-grid" aria-label="Aktivitas rapat Anda">
            <div class="user-activity-panel">
                <div class="user-section-heading">
                    <div>
                        <p>AGENDA ANDA</p>
                        <h2>Jadwal mendatang</h2>
                    </div>
                    <a href="{{ route('meeting-ui.user.schedules.index') }}">Semua jadwal <span aria-hidden="true">→</span></a>
                </div>
                <div class="user-activity-list">
                    @forelse ($upcomingSchedules as $schedule)
                        <article class="user-schedule-item">
                            <div class="user-schedule-date">
                                <strong>{{ $schedule->booking->meeting_date->translatedFormat('d') }}</strong>
                                <span>{{ $schedule->booking->meeting_date->translatedFormat('M') }}</span>
                            </div>
                            <div class="user-schedule-info">
                                <h3>{{ $schedule->booking->meeting_name }}</h3>
                                <p>{{ $schedule->booking->room->name }} <span>·</span>
                                    {{ substr($schedule->booking->start_time, 0, 5) }}–{{ substr($schedule->booking->end_time, 0, 5) }}</p>
                            </div>
                            <span class="user-schedule-check" aria-label="Disetujui">✓</span>
                        </article>
                    @empty
                        <div class="user-empty-state">
                            <span aria-hidden="true">✦</span>
                            <p>Belum ada jadwal terkonfirmasi.</p>
                            <a href="{{ route('meeting-ui.user.rooms.index') }}">Cari ruang untuk rapat berikutnya</a>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="user-activity-panel">
                <div class="user-section-heading">
                    <div>
                        <p>STATUS TERKINI</p>
                        <h2>Pengajuan terbaru</h2>
                    </div>
                    <a href="{{ route('meeting-ui.user.bookings.index') }}">Semua pengajuan <span aria-hidden="true">→</span></a>
                </div>
                <div class="user-activity-list">
                    @forelse ($recentBookings as $booking)
                        <a class="user-booking-item" href="{{ route('meeting-ui.user.bookings.show', $booking) }}">
                            <span class="user-booking-mark" aria-hidden="true">
                                {{ $booking->status === 'approved' ? '✓' : ($booking->status === 'rejected' ? '!' : '…') }}
                            </span>
                            <span class="user-booking-info">
                                <strong>{{ $booking->meeting_name }}</strong>
                                <small>{{ $booking->room->name }} <span>·</span> {{ $booking->meeting_date->translatedFormat('d M Y') }}</small>
                            </span>
                            <span class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span>
                        </a>
                    @empty
                        <div class="user-empty-state">
                            <span aria-hidden="true">＋</span>
                            <p>Belum ada pengajuan pemesanan.</p>
                            <a href="{{ route('meeting-ui.user.rooms.index') }}">Mulai dengan memilih ruangan</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
