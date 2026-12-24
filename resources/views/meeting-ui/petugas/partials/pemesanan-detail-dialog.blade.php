<dialog class="calendar-dialog booking-detail-dialog" data-booking-detail-dialog aria-labelledby="bookingDetailTitle">
    <div class="booking-detail-hero">
        <div class="booking-detail-heading">
            <span class="booking-detail-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="4" y="5" width="16" height="15" rx="2" stroke="currentColor"
                        stroke-width="1.7" />
                    <path d="M8 3v4m8-4v4M4 10h16m-11 4h3m-3 3h6" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" />
                </svg>
            </span>
            <div class="booking-detail-title">
                <p class="calendar-dialog-eyebrow">Ringkasan pemesanan</p>
                <h2 id="bookingDetailTitle" data-booking-detail-title></h2>
            </div>
            <button class="calendar-icon-button" type="button" data-booking-detail-close aria-label="Tutup detail">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
        <div class="booking-detail-status">
            <span class="booking-detail-status-label">Status pemesanan</span>
            <span class="status" data-booking-detail-status></span>
        </div>
    </div>

    <div class="calendar-dialog-body booking-detail-body">
        <div class="booking-detail-section-heading">
            <h3>Informasi rapat</h3>
            <span>RuangRapat</span>
        </div>
        <div class="booking-detail-grid">
            <article class="booking-detail-card">
                <span class="booking-detail-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="4" y="5" width="16" height="15" rx="2" stroke="currentColor"
                            stroke-width="1.7" />
                        <path d="M8 3v4m8-4v4M4 10h16" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" />
                    </svg>
                </span>
                <div><span class="booking-detail-label">Tanggal rapat</span><strong data-booking-detail-date></strong>
                </div>
            </article>
            <article class="booking-detail-card">
                <span class="booking-detail-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7" />
                        <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </span>
                <div><span class="booking-detail-label">Waktu (WIB)</span><strong data-booking-detail-time></strong>
                </div>
            </article>
            <article class="booking-detail-card">
                <span class="booking-detail-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 20V5a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v15M2 20h20M8 8h2m4 0h2m-8 4h2m4 0h2m-6 8v-4h4v4"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <div><span class="booking-detail-label">Ruangan</span><strong data-booking-detail-room></strong></div>
            </article>
            <article class="booking-detail-card">
                <span class="booking-detail-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7" />
                        <path
                            d="M3.5 20v-1.5A4.5 4.5 0 0 1 8 14h2a4.5 4.5 0 0 1 4.5 4.5V20m.5-12a3 3 0 0 1 0 5.8m2 2.2a4.5 4.5 0 0 1 3.5 4.4V20"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                    </svg>
                </span>
                <div><span class="booking-detail-label">Jumlah peserta</span><strong
                        data-booking-detail-attendees></strong></div>
            </article>
            <article class="booking-detail-card is-wide">
                <span class="booking-detail-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7" />
                        <path d="M5 20v-1a7 7 0 0 1 14 0v1" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" />
                    </svg>
                </span>
                <div><span class="booking-detail-label">Pemohon</span><strong data-booking-detail-organizer></strong>
                </div>
            </article>
        </div>

        <section class="booking-detail-notes" aria-labelledby="bookingNotesHeading">
            <h3 id="bookingNotesHeading">Catatan kebutuhan</h3>
            <p data-booking-detail-notes></p>
        </section>
    </div>

    <div class="calendar-dialog-actions">
        <button class="btn" type="button" data-booking-detail-print>Cetak Bukti</button>
        <button class="btn secondary" type="button" data-booking-detail-close>Tutup</button>
    </div>
</dialog>
