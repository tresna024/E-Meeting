@extends('meeting-ui.layouts.admin')
@section('title','Cetak Laporan')
@section('subtitle','Pratinjau laporan pemesanan ruang rapat.')
@section('actions')
<button class="btn" onclick="window.print()">▣ Cetak / Simpan PDF</button>
@endsection
@section('content')
<div class="card"><div class="card-head"><h2>Laporan Pemesanan • November 2026</h2></div><div class="table-wrap"><table data-client-pagination><thead><tr><th>No.</th><th>Agenda Rapat</th><th>Ruangan</th><th>Pemesan</th><th>Jadwal</th><th>Status</th></tr></thead><tbody><tr data-filter-row data-status="approved"><td>1</td><td><strong>Rapat Evaluasi Kinerja</strong></td><td>Selat Malaka</td><td>Andi Pratama</td><td>07 Nov 2026 · 09:00</td><td><span class="status approved">Disetujui</span></td></tr><tr data-filter-row data-status="pending"><td>2</td><td><strong>Koordinasi Divisi IT</strong></td><td>Ruang Belawan</td><td>Siti Aulia</td><td>07 Nov 2026 · 11:00</td><td><span class="status pending">Pending</span></td></tr><tr data-filter-row data-status="approved"><td>3</td><td><strong>Rapat Anggaran 2027</strong></td><td>Ruang Nusantara</td><td>Budi Santoso</td><td>08 Nov 2026 · 10:00</td><td><span class="status approved">Disetujui</span></td></tr><tr data-filter-row data-status="rejected"><td>4</td><td><strong>Review Program Kerja</strong></td><td>Selat Malaka</td><td>Fajar Rizki</td><td>09 Nov 2026 · 13:30</td><td><span class="status rejected">Ditolak</span></td></tr><tr data-filter-row data-status="pending"><td>5</td><td><strong>Pembahasan Operasional</strong></td><td>Ruang Belawan</td><td>Dina Putri</td><td>10 Nov 2026 · 14:00</td><td><span class="status pending">Pending</span></td></tr></tbody></table></div></div>
@endsection
