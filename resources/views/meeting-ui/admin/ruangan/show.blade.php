@extends('meeting-ui.layouts.admin')
@section('title', 'Detail Ruangan')
@section('subtitle', 'Informasi fasilitas dan status ruangan.')
@section('actions')

@endsection
@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Selat Malaka</h2>
        </div>
        <div class="card-body">
            <div class="room-art" style="border-radius:12px;margin-bottom:24px">🏢</div>
            <dl class="detail">
                <dt>Nama Ruangan</dt>
                <dd>Selat Malaka</dd>
                <dt>Kapasitas</dt>
                <dd>30 Orang</dd>
                <dt>Fasilitas</dt>
                <dd>Proyektor, AC, Wi-Fi</dd>
                <dt>Status Operasional</dt>
                <dd><span class="status approved">Disetujui</span></dd>
            </dl>
            <div class="form-actions"><a class="btn secondary"
                    href="{{ route('meeting-ui.page', ['role' => 'admin', 'menu' => 'ruangan', 'page' => 'index']) }}">Kembali</a><a
                    class="btn"
                    href="{{ route('meeting-ui.page', ['role' => 'admin', 'menu' => 'ruangan', 'page' => 'edit']) }}">Edit
                    Ruangan</a></div>
        </div>
    </div>
@endsection
