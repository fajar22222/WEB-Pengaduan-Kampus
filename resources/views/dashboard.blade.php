@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
    @php
        $statistik = [
            [
                'label' => 'Total Pengaduan',
                'nilai' => $ringkasan['total'],
                'ikon' => 'clipboard',
                'warna' => 'navy',
                'catatan' => 'pengaduan tercatat',
            ],
            [
                'label' => 'Menunggu',
                'nilai' => $ringkasan['per_status']['Menunggu'],
                'ikon' => 'clock',
                'warna' => 'amber',
                'catatan' => 'perlu diverifikasi',
            ],
            [
                'label' => 'Diproses',
                'nilai' => $ringkasan['per_status']['Diproses'],
                'ikon' => 'wrench',
                'warna' => 'teal',
                'catatan' => 'sedang ditangani',
            ],
            [
                'label' => 'Selesai',
                'nilai' => $ringkasan['per_status']['Selesai'],
                'ikon' => 'check-circle',
                'warna' => 'navy',
                'catatan' => 'telah diselesaikan',
            ],
        ];

        $daftar = auth()->user()->adalahAdmin()
            ? (Route::has('admin.pengaduan.index') ? route('admin.pengaduan.index') : route('pengaduan.index'))
            : (auth()->user()->adalahPetugas() ? route('tugas.index') : route('pengaduan.index'));
    @endphp

    <div class="page-head">
        <div>
            <h1>Selamat datang, {{ auth()->user()->nama }}</h1>
            <p class="sub">Pantau dan kelola pengaduan fasilitas kampus dari satu tempat.</p>
        </div>
        <div class="actions">
            <span class="date-pill"><x-icon name="history" /> {{ now()->translatedFormat('d F Y') }}</span>
            @if (auth()->user()->adalahPelapor() && Route::has('pengaduan.create'))
                <a class="btn" href="{{ route('pengaduan.create') }}"><x-icon name="plus" /> Buat Pengaduan</a>
            @elseif (auth()->user()->adalahAdmin() && Route::has('admin.pengaduan.index'))
                <a class="btn" href="{{ route('admin.pengaduan.index') }}"><x-icon name="clipboard" /> Lihat Aduan Masuk</a>
            @elseif (Route::has('tugas.index'))
                <a class="btn" href="{{ route('tugas.index') }}"><x-icon name="briefcase" /> Lihat Tugas</a>
            @endif
        </div>
    </div>

    <div class="stat-grid">
        @foreach ($statistik as $item)
            <div class="stat stat--{{ $item['warna'] }}">
                <div class="stat-head">
                    <span class="stat-label">{{ $item['label'] }}</span>
                    <span class="stat-icon"><x-icon :name="$item['ikon']" /></span>
                </div>
                <div class="stat-value">{{ $item['nilai'] }}</div>
                <div class="stat-trend"><x-icon name="arrow-up-right" /> {{ $item['catatan'] }}</div>
            </div>
        @endforeach
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>Aduan Terbaru</h2>
            <a class="link-sm" href="{{ $daftar }}">Lihat Semua &rarr;</a>
        </div>

        @if ($terbaru->isEmpty())
            <x-empty-state pesan="Belum ada pengaduan yang dapat ditampilkan." />
        @else
            <div class="table-wrap" style="border:0">
                <table class="table">
                    <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Judul</th>
                        <th>Pelapor</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($terbaru as $item)
                        <tr>
                            <td class="ticket">{{ $item->nomor_tiket }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->pelapor?->nama ?? '—' }}</td>
                            <td>{{ $item->lokasi?->label() ?? '—' }}</td>
                            <td><x-status-badge :status="$item->status" /></td>
                            <td class="nowrap">{{ $item->tanggal_dibuat?->format('d/m/Y') }}</td>
                            <td class="nowrap">
                                <a class="btn btn--ghost btn--sm" href="{{ route('pengaduan.show', $item) }}">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Ringkasan Kategori</h2>
            <span class="sub small">Lima kategori teratas</span>
        </div>

        @if (empty($ringkasan['per_kategori']))
            <x-empty-state pesan="Belum ada aduan per kategori." />
        @else
            <div class="mini-grid">
                @foreach ($ringkasan['per_kategori'] as $nama => $jumlah)
                    <article class="mini-card">
                        <div class="mini-thumb"><x-icon name="tag" /></div>
                        <h3>{{ $nama }}</h3>
                        <p>{{ $jumlah }} aduan tercatat</p>
                        <span class="mini-badge">Aktif</span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
