@extends('meeting-ui.layouts.admin')
@section('title', 'Tambah Pengguna')
@section('subtitle', 'Lengkapi informasi akun dan akses pengguna.')
@section('content')
    <div class="card">
        <div class="card-head"><h2>Informasi Pengguna</h2></div>
        <div class="card-body">
            <form data-demo-form>
                <div class="form-grid">
                    <div class="form-field"><label>Nama Lengkap</label><input type="text" placeholder="Nama pegawai" required></div>
                    <div class="form-field"><label>Email</label><input type="email" placeholder="email@instansi.id" required></div>
                    <div class="form-field"><label>Divisi</label><select required><option value="">Pilih Divisi</option><option>Divisi IT</option><option>SDM</option><option>Manajemen</option><option>Operasional</option><option>Keuangan</option></select></div>
                    <div class="form-field"><label>Peran</label><select required><option value="">Pilih Peran</option><option>Admin</option><option>Petugas</option><option>Pimpinan</option></select></div>
                    <div class="form-field"><label>Kata Sandi</label><input type="password" placeholder="Buat kata sandi" required></div>
                </div>
                <div class="form-actions">
                    <a class="btn secondary" href="{{ route('meeting-ui.page', ['role' => 'admin', 'menu' => 'pengguna']) }}">Batal</a>
                    <button class="btn" type="submit">Simpan (Demo)</button>
                </div>
            </form>
        </div>
    </div>
@endsection
