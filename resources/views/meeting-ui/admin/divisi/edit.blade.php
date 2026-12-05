@extends('meeting-ui.layouts.admin')
@section('title','Edit Divisi')
@section('subtitle','Lengkapi informasi pada formulir di bawah ini.')
@section('actions')

@endsection
@section('content')
<div class="card"><div class="card-head"><h2>Informasi Edit Divisi</h2></div><div class="card-body"><form data-demo-form><div class="form-grid"><div class="form-field "><label>Nama Divisi</label><input type="text" placeholder="Contoh: Divisi IT" value="Divisi IT" required></div><div class="form-field "><label>Keterangan</label><input type="text" placeholder="Deskripsi divisi" value="Teknologi Informasi" required></div></div><div class="form-actions"><a class="btn secondary" href="{{ route('meeting-ui.page',['role'=>'admin','menu'=>'divisi','page'=>'index']) }}">Batal</a><button class="btn" type="submit">Simpan (Demo)</button></div></form></div></div>
@endsection
