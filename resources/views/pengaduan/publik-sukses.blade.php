@extends('layouts.public')

@section('title', 'Pengaduan Terkirim')

@section('content')
    <div class="public-page-head">
        <p class="eyebrow">Berhasil</p>
        <h1 class="public-title">Pengaduan Berhasil Dikirim</h1>
        <p class="public-sub">Simpan nomor tiket ini untuk mengecek status pengaduan Anda.</p>
    </div>

    <div class="public-card public-card--narrow">
        <div class="ticket-box">
            <div class="ticket-label">Nomor Tiket</div>
            <div class="ticket-number">{{ $pengaduan->nomor_tiket }}</div>
        </div>

        <dl class="detail-grid" style="margin-top:18px">
            <div class="detail-item">
                <dt>Judul</dt>
                <dd>{{ $pengaduan->judul }}</dd>
            </div>
            <div class="detail-item">
                <dt>Status</dt>
                <dd><x-status-badge :status="$pengaduan->status" /></dd>
            </div>
            <div class="detail-item">
                <dt>Tanggal</dt>
                <dd>{{ $pengaduan->tanggal_dibuat?->format('d M Y H:i') }}</dd>
            </div>
        </dl>

        <div class="form-actions" style="margin-top:20px">
            <a class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" href="{{ route('lapor.cek') }}">Cek Status Pengaduan</a>
            <a class="btn btn--ghost" href="{{ route('lapor.create') }}">Buat Laporan Lain</a>
        </div>
    </div>
@endsection
