@extends('meeting-ui.layouts.admin')
@section('title', 'Tambah Divisi')
@section('subtitle', 'Lengkapi informasi divisi baru.')
@section('content')
    <div class="card">
        <div class="card-head"><h2>Informasi Divisi</h2></div>
        <div class="card-body">
            <form data-demo-form>
                <div class="form-grid">
                    <div class="form-field"><label>Nama Divisi</label><input type="text" placeholder="Contoh: Divisi IT" required></div>
                    <div class="form-field"><label>Keterangan</label><input type="text" placeholder="Deskripsi divisi" required></div>
                </div>
                <div class="form-actions">
                    <a class="btn secondary" href="{{ route('meeting-ui.page', ['role' => 'admin', 'menu' => 'divisi']) }}">Batal</a>
                    <button class="btn" type="submit">Simpan (Demo)</button>
                </div>
            </form>
        </div>
    </div>
@endsection
