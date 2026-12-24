@extends('meeting-ui.layouts.admin')
@section('title', 'Laporan & Rekapitulasi')
@section('subtitle', 'Lihat dan filter riwayat pemakaian ruang rapat.')
@section('actions')
    <a class="btn secondary" href="{{ route('meeting-ui.page', ['role' => 'admin', 'menu' => 'laporan', 'page' => 'cetak']) }}">▣ Tampilan Cetak</a>
@endsection
@section('content')
    <div class="stats">
        <div class="stat"><div><span class="muted">Total Reservasi</span><strong>128</strong><small>Bulan berjalan</small></div><div class="stat-icon">▦</div></div>
        <div class="stat"><div><span class="muted">Disetujui</span><strong>96</strong><small>75% permintaan</small></div><div class="stat-icon">✓</div></div>
        <div class="stat"><div><span class="muted">Pending</span><strong>18</strong><small>Menunggu approval</small></div><div class="stat-icon">◷</div></div>
        <div class="stat"><div><span class="muted">Ditolak</span><strong>14</strong><small>11% permintaan</small></div><div class="stat-icon">!</div></div>
    </div>

    <div class="card">
        <div class="card-head"><h2>Filter Laporan</h2></div>
        <div class="toolbar">
            <input class="field" type="date" value="2026-11-01" aria-label="Tanggal mulai">
            <input class="field" type="date" value="2026-11-30" aria-label="Tanggal akhir">
            <select class="field" aria-label="Filter ruangan">
                <option>Semua Ruangan</option>
                <option>Selat Malaka</option>
            </select>
            <select class="field" aria-label="Filter divisi">
                <option>Semua Divisi</option>
                <option>Divisi IT</option>
            </select>
            <button class="btn" type="button" data-demo-action="filter laporan">Terapkan Filter</button>
            <button class="btn secondary" type="button" data-demo-action="ekspor CSV">Ekspor CSV</button>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h2>Rekapitulasi Penggunaan Ruangan</h2></div>
        <div class="toolbar">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/>
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <input type="search" data-search placeholder="Cari agenda, ruangan atau pemesan..." aria-label="Cari laporan pemesanan">
            </label>
            <select class="field" data-filter-status aria-label="Filter status laporan">
                <option value="">Semua status</option>
                <option value="approved">Disetujui</option>
                <option value="pending">Pending</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>
        <div class="table-wrap">
            <table class="data-table" data-client-pagination>
                <caption class="sr-only">Rekapitulasi pemakaian ruang rapat berdasarkan agenda dan status</caption>
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Agenda Rapat</th>
                        <th scope="col">Ruangan</th>
                        <th scope="col">Pemesan</th>
                        <th scope="col">Jadwal</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-filter-row data-status="approved">
                        <td>1</td>
                        <td><strong>Rapat Evaluasi Kinerja</strong></td>
                        <td>Selat Malaka</td>
                        <td>Andi Pratama</td>
                        <td>07 Nov 2026 · 09:00</td>
                        <td><span class="status approved">Disetujui</span></td>
                    </tr>
                    <tr data-filter-row data-status="pending">
                        <td>2</td>
                        <td><strong>Koordinasi Divisi IT</strong></td>
                        <td>Ruang Belawan</td>
                        <td>Siti Aulia</td>
                        <td>07 Nov 2026 · 11:00</td>
                        <td><span class="status pending">Pending</span></td>
                    </tr>
                    <tr data-filter-row data-status="approved">
                        <td>3</td>
                        <td><strong>Rapat Anggaran 2027</strong></td>
                        <td>Ruang Nusantara</td>
                        <td>Budi Santoso</td>
                        <td>08 Nov 2026 · 10:00</td>
                        <td><span class="status approved">Disetujui</span></td>
                    </tr>
                    <tr data-filter-row data-status="rejected">
                        <td>4</td>
                        <td><strong>Review Program Kerja</strong></td>
                        <td>Selat Malaka</td>
                        <td>Fajar Rizki</td>
                        <td>09 Nov 2026 · 13:30</td>
                        <td><span class="status rejected">Ditolak</span></td>
                    </tr>
                    <tr data-filter-row data-status="pending">
                        <td>5</td>
                        <td><strong>Pembahasan Operasional</strong></td>
                        <td>Ruang Belawan</td>
                        <td>Dina Putri</td>
                        <td>10 Nov 2026 · 14:00</td>
                        <td><span class="status pending">Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
