@extends('meeting-ui.layouts.admin')
@section('title', 'Master Pengguna')
@section('subtitle', 'Kelola pegawai, akun, divisi dan hak akses pengguna.')
@section('actions')
    <button class="btn" type="button" data-user-modal="create">＋ Tambah Pengguna</button>
@endsection
@section('content')
    @php
        $users = [
            ['Andi Pratama', 'andi@contoh.id', 'Divisi IT', 'Admin'],
            ['Siti Aulia', 'siti@contoh.id', 'SDM', 'Petugas'],
            ['Budi Santoso', 'budi@contoh.id', 'Manajemen', 'Pimpinan'],
            ['Dina Putri', 'dina@contoh.id', 'Operasional', 'Petugas'],
            ['Fajar Rizki', 'fajar@contoh.id', 'Keuangan', 'Petugas'],
        ];
    @endphp
    <div class="card">
        <div class="card-head"><h2>Daftar Pengguna</h2></div>
        <div class="toolbar">
            <label class="topbar-search table-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/>
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <input type="search" data-search placeholder="Cari nama, email, divisi..." aria-label="Cari pengguna">
            </label>
        </div>
        <div class="table-wrap">
            <table class="data-table" data-client-pagination>
                <caption class="sr-only">Daftar pengguna demo beserta email, divisi, peran, dan tindakan</caption>
                <thead>
                    <tr>
                        <th scope="col">No.</th><th scope="col">Nama</th><th scope="col">Email</th>
                        <th scope="col">Divisi</th><th scope="col">Peran</th><th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                        <tr data-filter-row>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $user[0] }}</strong></td>
                            <td>{{ $user[1] }}</td>
                            <td>{{ $user[2] }}</td>
                            <td><span class="chip role-{{ strtolower($user[3]) }}">{{ $user[3] }}</span></td>
                            <td>
                                <div class="actions">
                                    <button class="room-action" type="button" data-user-modal="edit" data-user-name="{{ $user[0] }}" data-user-email="{{ $user[1] }}" data-user-division="{{ $user[2] }}" data-user-role="{{ $user[3] }}" aria-label="Edit {{ $user[0] }}" title="Edit">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m14 6 4 4M4 20l4.3-.9L19 8.4a2.1 2.1 0 0 0-3-3L5.3 16.1 4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                    <button class="room-action is-danger" type="button" data-demo-action="hapus pengguna" aria-label="Hapus {{ $user[0] }}" title="Hapus">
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
    <dialog class="room-dialog" data-user-dialog aria-labelledby="userDialogTitle">
        <form data-user-form>
            <div class="room-dialog-head">
                <div>
                    <p class="room-dialog-eyebrow">Mode demo · perubahan tidak disimpan ke server</p>
                    <h2 id="userDialogTitle" data-user-title>Tambah Pengguna</h2>
                </div>
                <button class="room-dialog-close" type="button" data-user-close aria-label="Tutup dialog">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="room-dialog-content">
                <div class="room-form-grid">
                    <label class="room-form-field">
                        <span>Nama Lengkap <b>*</b></span>
                        <input name="name" type="text" placeholder="Nama pegawai" required>
                    </label>
                    <label class="room-form-field">
                        <span>Email <b>*</b></span>
                        <input name="email" type="email" placeholder="email@instansi.id" required>
                    </label>
                    <label class="room-form-field">
                        <span>Divisi <b>*</b></span>
                        <select name="division" required>
                            <option value="">Pilih Divisi</option>
                            <option>Divisi IT</option>
                            <option>SDM</option>
                            <option>Manajemen</option>
                            <option>Operasional</option>
                            <option>Keuangan</option>
                        </select>
                    </label>
                    <label class="room-form-field">
                        <span>Peran <b>*</b></span>
                        <select name="role" required>
                            <option value="">Pilih Peran</option>
                            <option>Admin</option>
                            <option>Petugas</option>
                            <option>Pimpinan</option>
                        </select>
                    </label>
                    <label class="room-form-field is-wide">
                        <span>Kata Sandi <b data-user-password-required>*</b></span>
                        <input name="password" type="password" placeholder="Isi untuk membuat atau mengubah kata sandi">
                        <small data-user-password-hint></small>
                    </label>
                </div>
            </div>
            <div class="room-dialog-actions">
                <button class="btn secondary" type="button" data-user-close>Batal</button>
                <button class="btn" type="submit" data-user-submit>Tambah (Demo)</button>
            </div>
        </form>
    </dialog>
@endsection
