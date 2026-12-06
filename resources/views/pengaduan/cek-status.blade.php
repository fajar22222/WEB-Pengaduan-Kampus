@extends('layouts.public')

@section('title', 'Cek Status Pengaduan')

@section('content')
    <div class="public-page-head">
        <p class="eyebrow">Pantau Laporan</p>
        <h1 class="public-title">Cek Status Pengaduan</h1>
        <p class="public-sub">Masukkan nomor tiket dan email yang digunakan saat melapor.</p>
    </div>

    <div class="public-card public-card--narrow">
        <form method="POST" action="{{ route('lapor.cek.submit') }}" class="form-grid">
            @csrf
            <div class="field">
                <label for="nomor_tiket">Nomor Tiket</label>
                <input id="nomor_tiket" name="nomor_tiket" class="input" required maxlength="30"
                       value="{{ old('nomor_tiket', $nomorTiket ?? '') }}" placeholder="Contoh: PGD-2026-0001">
                @error('nomor_tiket') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="email">Email Pelapor</label>
                <input id="email" name="email" type="email" class="input" required maxlength="100"
                       value="{{ old('email', $email ?? '') }}" placeholder="Email saat melapor">
                @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
            <div class="form-actions">
                <button class="btn btn--primary" type="submit"><x-icon name="history" /> Cek Status</button>
                <a class="btn btn--teal" href="{{ route('lapor.create') }}"><x-icon name="plus" /> Buat Laporan</a>
            </div>
        </form>
    </div>

    @if (!empty($dicari))
        <div class="public-card" style="margin-top:18px">
            @if (!empty($hasil))
                <div class="page-head" style="margin-bottom:12px">
                    <div>
                        <h2 style="margin:0;font-size:20px">{{ $hasil->nomor_tiket }}</h2>
                        <p class="sub" style="margin:4px 0 0">{{ $hasil->judul }}</p>
                    </div>
                    <x-status-badge :status="$hasil->status" />
                </div>

                <dl class="detail-grid">
                    <div class="detail-item">
                        <dt>Lokasi</dt>
                        <dd>{{ $hasil->lokasi?->label() ?? '—' }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>Kategori</dt>
                        <dd>{{ $hasil->kategori?->nama_kategori ?? '—' }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>Tanggal Dibuat</dt>
                        <dd>{{ $hasil->tanggal_dibuat?->format('d M Y H:i') }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>Pembaruan Terakhir</dt>
                        <dd>{{ $hasil->tanggal_diperbarui?->format('d M Y H:i') ?? '—' }}</dd>
                    </div>
                </dl>

                @if ($hasil->riwayat->isNotEmpty())
                    <h3 style="margin:18px 0 10px;font-size:15px">Riwayat Status</h3>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($hasil->riwayat->sortByDesc('tanggal_perubahan') as $r)
                                <tr>
                                    <td>{{ $r->tanggal_perubahan?->format('d M Y H:i') }}</td>
                                    <td><x-status-badge :status="$r->status_baru" /></td>
                                    <td>{{ $r->catatan ?: '—' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                <div class="alert alert--danger" role="status">Data pengaduan tidak ditemukan. Pastikan nomor tiket dan email sesuai.</div>
            @endif
        </div>
    @endif
@endsection
