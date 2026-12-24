@extends('meeting-ui.layouts.petugas')
@section('title', 'Riwayat Pemesanan')
@section('subtitle', 'Telusuri seluruh riwayat pengajuan dan hasil persetujuan.')
@section('actions')
@endsection
@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Riwayat Pengajuan</h2>
        </div>
        <div class="toolbar">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8" />
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <input type="search" data-search placeholder="Cari agenda, ruangan atau pemesan..."
                    aria-label="Cari riwayat pemesanan">
            </label>
            <select class="field" data-filter-status aria-label="Filter status riwayat">
                <option value="">Semua status</option>
                <option value="approved">Disetujui</option>
                <option value="pending">Pending</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>
        <div class="table-wrap">
            <table class="data-table" data-client-pagination>
                <caption class="sr-only">Riwayat pengajuan pemesanan beserta ruangan, jadwal, dan status</caption>
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Agenda Rapat</th>
                        <th scope="col">Ruangan</th>
                        <th scope="col">Pemesan</th>
                        <th scope="col">Jadwal</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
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
                        <td><a class="btn secondary"
                                href="{{ route('meeting-ui.page', ['role' => 'petugas', 'menu' => 'riwayat', 'page' => 'show']) }}">Detail</a>
                        </td>
                    </tr>
                    <tr data-filter-row data-status="pending">
                        <td>2</td>
                        <td><strong>Koordinasi Divisi IT</strong></td>
                        <td>Ruang Belawan</td>
                        <td>Siti Aulia</td>
                        <td>07 Nov 2026 · 11:00</td>
                        <td><span class="status pending">Pending</span></td>
                        <td><a class="btn secondary"
                                href="{{ route('meeting-ui.page', ['role' => 'petugas', 'menu' => 'riwayat', 'page' => 'show']) }}">Detail</a>
                        </td>
                    </tr>
                    <tr data-filter-row data-status="approved">
                        <td>3</td>
                        <td><strong>Rapat Anggaran 2027</strong></td>
                        <td>Ruang Nusantara</td>
                        <td>Budi Santoso</td>
                        <td>08 Nov 2026 · 10:00</td>
                        <td><span class="status approved">Disetujui</span></td>
                        <td><a class="btn secondary"
                                href="{{ route('meeting-ui.page', ['role' => 'petugas', 'menu' => 'riwayat', 'page' => 'show']) }}">Detail</a>
                        </td>
                    </tr>
                    <tr data-filter-row data-status="rejected">
                        <td>4</td>
                        <td><strong>Review Program Kerja</strong></td>
                        <td>Selat Malaka</td>
                        <td>Fajar Rizki</td>
                        <td>09 Nov 2026 · 13:30</td>
                        <td><span class="status rejected">Ditolak</span></td>
                        <td><a class="btn secondary"
                                href="{{ route('meeting-ui.page', ['role' => 'petugas', 'menu' => 'riwayat', 'page' => 'show']) }}">Detail</a>
                        </td>
                    </tr>
                    <tr data-filter-row data-status="pending">
                        <td>5</td>
                        <td><strong>Pembahasan Operasional</strong></td>
                        <td>Ruang Belawan</td>
                        <td>Dina Putri</td>
                        <td>10 Nov 2026 · 14:00</td>
                        <td><span class="status pending">Pending</span></td>
                        <td><a class="btn secondary"
                                href="{{ route('meeting-ui.page', ['role' => 'petugas', 'menu' => 'riwayat', 'page' => 'show']) }}">Detail</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
