@extends('meeting-ui.layouts.admin')
@section('title', 'Detail Pengajuan')
@section('subtitle', 'Periksa detail reservasi dan validasi ketersediaan sebelum memberi keputusan.')
@section('actions')
    <a class="btn secondary" href="{{ route('meeting-ui.admin.bookings.index') }}">Kembali ke Pengajuan</a>
@endsection
@section('content')
    @if (session('success'))<p class="notice success" role="status">{{ session('success') }}</p>@endif
    @if ($errors->any())<p class="notice error" role="alert">{{ $errors->first() }}</p>@endif
    <div class="card">
        <div class="card-head"><h2>{{ $booking->meeting_name }}</h2></div>
        <div class="card-body">
            <dl class="detail">
                <dt>Kode pemesanan</dt><dd>{{ $booking->booking_code }}</dd>
                <dt>Pemohon</dt><dd>{{ $booking->requester_name }} ({{ $booking->user->username }})</dd>
                <dt>Ruangan</dt><dd>{{ $booking->room->name }} · kapasitas {{ $booking->room->capacity }}</dd>
                <dt>Tanggal</dt><dd>{{ $booking->meeting_date->translatedFormat('d F Y') }}</dd>
                <dt>Waktu</dt><dd>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB</dd>
                <dt>Status</dt><dd><span class="status {{ $booking->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking->status] }}</span></dd>
                @if ($booking->reviewer)
                    <dt>Diproses oleh</dt><dd>{{ $booking->reviewer->name }} · {{ $booking->reviewed_at?->translatedFormat('d F Y H:i') }} WIB</dd>
                @endif
                @if ($booking->status === 'rejected')
                    <dt>Alasan penolakan</dt><dd>{{ $booking->admin_note }}</dd>
                @endif
            </dl>
        </div>
    </div>
    @if ($booking->status === 'pending')
        <div class="card">
            <div class="card-head"><h2>Keputusan Admin</h2></div>
            <div class="card-body">
                @if ($conflict)
                    <p class="notice error">Ada jadwal resmi yang bertabrakan: {{ $conflict->meeting_name }} ({{ $conflict->meeting_date->translatedFormat('d M Y') }}, {{ substr($conflict->start_time, 0, 5) }}–{{ substr($conflict->end_time, 0, 5) }}). Pengajuan tidak dapat disetujui sebelum konflik diselesaikan.</p>
                @elseif (! $booking->room->is_active)
                    <p class="notice error">Ruangan tidak aktif. Pengajuan tidak dapat disetujui.</p>
                @else
                    <p>Tidak ditemukan jadwal resmi yang bertabrakan.</p>
                @endif
                <div class="form-actions">
                    <form method="post" action="{{ route('meeting-ui.admin.bookings.approve', $booking) }}">
                        @csrf
                        <button class="btn success" type="submit" @disabled($conflict || ! $booking->room->is_active)>Setujui Pengajuan</button>
                    </form>
                    <form method="post" action="{{ route('meeting-ui.admin.bookings.reject', $booking) }}">
                        @csrf
                        <label class="form-field"><span>Alasan penolakan (wajib)</span><textarea name="admin_note" required minlength="3" maxlength="2000">{{ old('admin_note') }}</textarea></label>
                        <button class="btn danger" type="submit">Tolak Pengajuan</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
