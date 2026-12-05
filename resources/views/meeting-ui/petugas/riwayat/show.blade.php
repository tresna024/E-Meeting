@extends('meeting-ui.layouts.petugas')
@section('title', 'Detail Pengajuan')
@section('subtitle', 'Informasi status dan keputusan administrator.')
@section('actions')
    <a class="btn secondary" href="{{ route('meeting-ui.user.bookings.index') }}">Kembali ke Pemesanan</a>
@endsection
@section('content')
    <div class="card">
        <div class="card-head"><h2>{{ $booking->meeting_name }}</h2></div>
        <div class="card-body">
            <dl class="detail">
                <dt>Kode pemesanan</dt><dd>{{ $booking->booking_code }}</dd>
                <dt>Nama pemohon</dt><dd>{{ $booking->requester_name }}</dd>
                <dt>Ruangan</dt><dd>{{ $booking->room->name }}</dd>
                <dt>Tanggal</dt><dd>{{ $booking->meeting_date->translatedFormat('d F Y') }}</dd>
                <dt>Waktu</dt><dd>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB</dd>
                <dt>Status</dt><dd><span class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span></dd>
                @if ($booking->reviewed_at)
                    <dt>Diproses pada</dt><dd>{{ $booking->reviewed_at->translatedFormat('d F Y H:i') }} WIB</dd>
                @endif
                @if ($booking->status === 'rejected')
                    <dt>Alasan penolakan</dt><dd>{{ $booking->admin_note }}</dd>
                @endif
            </dl>
        </div>
    </div>
@endsection
