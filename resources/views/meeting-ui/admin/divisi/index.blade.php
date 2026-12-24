@extends('meeting-ui.layouts.admin')
@section('title', 'Master Divisi')
@section('subtitle', 'Kelola unit kerja dan informasi divisi.')
@section('actions')
    <button class="btn" type="button" data-division-modal="create">＋ Tambah Divisi</button>
@endsection
@section('content')
    @php
        $divisions = [
            ['Divisi IT', 'Teknologi Informasi', '12 pegawai'],
            ['Divisi SDM', 'Sumber Daya Manusia', '9 pegawai'],
            ['Divisi Operasional', 'Operasional Pelabuhan', '16 pegawai'],
            ['Divisi Keuangan', 'Keuangan dan Akuntansi', '7 pegawai'],
        ];
    @endphp
    <div class="card">
        <div class="card-head">
            <h2>Data Divisi</h2>
        </div>
        <div class="toolbar">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/>
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <input type="search" data-search placeholder="Cari nama atau keterangan divisi..." aria-label="Cari divisi">
            </label>
        </div>
        <div class="table-wrap">
            <table class="data-table" data-client-pagination>
                <caption class="sr-only">Daftar divisi demo beserta keterangan dan jumlah pegawai</caption>
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama Divisi</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col">Jumlah Pegawai</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($divisions as $index => $division)
                        <tr data-filter-row>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $division[0] }}</strong></td>
                            <td>{{ $division[1] }}</td>
                            <td>{{ $division[2] }}</td>
                            <td>
                                <div class="actions">
                                    <button class="room-action" type="button" data-division-modal="edit" data-division-name="{{ $division[0] }}" data-division-description="{{ $division[1] }}" aria-label="Edit {{ $division[0] }}" title="Edit">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m14 6 4 4M4 20l4.3-.9L19 8.4a2.1 2.1 0 0 0-3-3L5.3 16.1 4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                    <button class="room-action is-danger" type="button" data-division-delete aria-label="Hapus {{ $division[0] }}" title="Hapus">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <dialog class="room-dialog" data-division-dialog aria-labelledby="divisionDialogTitle">
        <form data-division-form>
            <div class="room-dialog-head">
                <div>
                    <p class="room-dialog-eyebrow">Mode demo · perubahan tidak disimpan ke server</p>
                    <h2 id="divisionDialogTitle" data-division-title>Tambah Divisi</h2>
                </div>
                <button class="room-dialog-close" type="button" data-division-close aria-label="Tutup dialog">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="room-dialog-content">
                <div class="room-form-grid">
                    <label class="room-form-field is-wide">
                        <span>Nama Divisi <b>*</b></span>
                        <input name="name" type="text" placeholder="Contoh: Divisi IT" required>
                    </label>
                    <label class="room-form-field is-wide">
                        <span>Keterangan <b>*</b></span>
                        <textarea name="description" rows="3" placeholder="Deskripsi divisi" required></textarea>
                    </label>
                </div>
            </div>
            <div class="room-dialog-actions">
                <button class="btn secondary" type="button" data-division-close>Batal</button>
                <button class="btn" type="submit" data-division-submit>Tambah (Demo)</button>
            </div>
        </form>
    </dialog>
    <dialog class="room-dialog" data-division-delete-dialog aria-labelledby="divisionDeleteTitle">
        <div class="room-dialog-head">
            <div>
                <p class="room-dialog-eyebrow">Mode demo · perubahan tidak disimpan ke server</p>
                <h2 id="divisionDeleteTitle">Hapus Divisi</h2>
            </div>
            <button class="room-dialog-close" type="button" data-division-delete-close aria-label="Tutup dialog">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>
        <div class="room-dialog-content">
            <p>Apakah Anda yakin ingin menghapus <strong data-division-delete-name></strong>?</p>
        </div>
        <div class="room-dialog-actions">
            <button class="btn secondary" type="button" data-division-delete-close>Batal</button>
            <button class="btn danger" type="button" data-division-delete-confirm>Hapus (Demo)</button>
        </div>
    </dialog>
@endsection
