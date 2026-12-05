@extends('meeting-ui.layouts.admin')
@section('title', 'Edit Pengguna')
@section('subtitle', 'Lengkapi informasi pada formulir di bawah ini.')
@section('actions')

@endsection
@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Informasi Edit Pengguna</h2>
        </div>
        <div class="card-body">
            <form data-demo-form>
                <div class="form-grid">
                    <div class="form-field "><label>Nama Lengkap</label><input type="text" placeholder="Nama pegawai"
                            value="Andi Pratama" required></div>
                    <div class="form-field "><label>Email</label><input type="email" placeholder="email@instansi.id"
                            value="andi@contoh.id" required></div>
                    <div class="form-field "><label>Divisi</label><select required>
                            <option value="">Pilih Divisi</option>
                            <option>Divisi IT</option>
                            <option>SDM</option>
                            <option>Manajemen</option>
                            <option>Operasional</option>
                            <option>Keuangan</option>
                        </select></div>
                    <div class="form-field "><label>Role</label><select required>
                            <option value="">Pilih Role</option>
                            <option>Admin</option>
                            <option>Petugas</option>
                            <option>Pimpinan</option>
                        </select></div>
                    <div class="form-field "><label>Password</label><input type="password"
                            placeholder="Isi untuk membuat atau mengubah password" value="" required></div>
                </div>
                <div class="form-actions"><a class="btn secondary"
                        href="{{ route('meeting-ui.page', ['role' => 'admin', 'menu' => 'pengguna', 'page' => 'index']) }}">Batal</a><button
                        class="btn" type="submit">Simpan (Demo)</button></div>
            </form>
        </div>
    </div>
@endsection
