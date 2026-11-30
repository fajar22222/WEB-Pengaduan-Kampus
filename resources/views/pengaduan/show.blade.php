@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $pengaduan->nomor_tiket }}</h1>
            <p class="sub">{{ $pengaduan->judul }}</p>
        </div>
        <div class="actions">
            @if (auth()->user()->adalahPelapor() && Route::has('pengaduan.index'))
                <a class="btn btn--ghost" href="{{ route('pengaduan.index') }}">Kembali ke Aduan Saya</a>
            @elseif (auth()->user()->adalahAdmin() && Route::has('admin.pengaduan.index'))
                <a class="btn btn--ghost" href="{{ route('admin.pengaduan.index') }}">Kembali ke Aduan Masuk</a>
            @elseif (Route::has('tugas.index'))
                <a class="btn btn--ghost" href="{{ route('tugas.index') }}">Kembali ke Tugas</a>
            @endif
        </div>
    </div>

    <div class="split">
        <div>
            <div class="card">
                <h2>Data Pengaduan</h2>

                <dl class="detail-grid">
                    <div>
                        <dt>Status</dt>
                        <dd><x-status-badge :status="$pengaduan->status" /></dd>
                    </div>
                    <div>
                        <dt>Pelapor</dt>
                        <dd>{{ $pengaduan->pelapor?->nama ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Kategori</dt>
                        <dd>{{ $pengaduan->kategori?->nama_kategori ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Lokasi</dt>
                        <dd>{{ $pengaduan->lokasi?->label() ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Petugas</dt>
                        <dd>{{ $pengaduan->petugas?->nama ?? 'Belum ditugaskan' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal Dibuat</dt>
                        <dd>{{ $pengaduan->tanggal_dibuat?->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt>Terakhir Diperbarui</dt>
                        <dd>{{ $pengaduan->tanggal_diperbarui?->format('d/m/Y H:i') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Judul</dt>
                        <dd>{{ $pengaduan->judul }}</dd>
                    </div>
                </dl>

                <div style="margin-top:16px">
                    <dt class="muted small">Deskripsi</dt>
                    <dd class="desc">{{ $pengaduan->deskripsi }}</dd>
                </div>

                @if ($pengaduan->status === \App\Enums\StatusPengaduan::Ditolak && filled($pengaduan->catatan_admin))
                    <div class="alert alert--error" style="margin-top:16px">
                        <strong>Alasan penolakan:</strong> {{ $pengaduan->catatan_admin }}
                    </div>
                @endif
            </div>

            <div class="card">
                <h2>Linimasa Pengaduan</h2>

                @if ($pengaduan->riwayat->isEmpty())
                    <x-empty-state pesan="Belum ada catatan riwayat untuk pengaduan ini." />
                @else
                    <ul class="timeline">
                        @foreach ($pengaduan->riwayat as $riwayat)
                            <li>
                                <span class="dot"></span>
                                <div class="what">
                                    @if ($riwayat->status_sebelumnya)
                                        {{ $riwayat->status_sebelumnya->label() }}
                                        &rarr;
                                        {{ $riwayat->status_baru->label() }}
                                    @else
                                        {{ $riwayat->status_baru->label() }}
                                    @endif
                                </div>
                                <div class="when">
                                    {{ $riwayat->tanggal_perubahan?->format('d/m/Y H:i') }}
                                    &middot; {{ $riwayat->pengguna?->nama ?? 'Sistem' }}
                                </div>
                                @if (filled($riwayat->catatan))
                                    <p class="note">{{ $riwayat->catatan }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Aksi</h2>
                @if (Route::has('admin.pengaduan.verifikasi'))
                    @include('admin.pengaduan._aksi', ['pengaduan' => $pengaduan])
                @else
                    <p class="sub">Tidak ada aksi yang tersedia untuk peran atau status ini.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
