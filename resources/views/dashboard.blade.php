@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <p class="sub">Ringkasan pengaduan sesuai hak akses peran Anda.</p>
        </div>
        <div class="actions">
            @if (auth()->user()->adalahPelapor() && Route::has('pengaduan.create'))
                <a class="btn" href="{{ route('pengaduan.create') }}"><x-icon name="plus" /> Buat Pengaduan</a>
            @elseif (auth()->user()->adalahAdmin() && Route::has('admin.pengaduan.index'))
                <a class="btn" href="{{ route('admin.pengaduan.index') }}"><x-icon name="clipboard" /> Lihat Aduan Masuk</a>
            @elseif (Route::has('tugas.index'))
                <a class="btn" href="{{ route('tugas.index') }}"><x-icon name="briefcase" /> Lihat Tugas</a>
            @endif
        </div>
    </div>

    @php
        $kartu = [
            ['label' => 'Total Pengaduan', 'nilai' => $ringkasan['total'], 'ikon' => 'clipboard', 'warna' => 'navy'],
        ];

        foreach (\App\Enums\StatusPengaduan::cases() as $indeks => $status) {
            $kartu[] = [
                'label' => $status->label(),
                'nilai' => $ringkasan['per_status'][$status->value],
                'ikon' => match ($status) {
                    \App\Enums\StatusPengaduan::Menunggu => 'clock',
                    \App\Enums\StatusPengaduan::Diverifikasi => 'shield-check',
                    \App\Enums\StatusPengaduan::Ditolak => 'x-circle',
                    \App\Enums\StatusPengaduan::Diproses => 'wrench',
                    \App\Enums\StatusPengaduan::Selesai => 'check-circle',
                },
                'warna' => ['amber', 'teal', 'navy'][$indeks % 3],
            ];
        }
    @endphp

    <div class="stat-grid">
        @foreach ($kartu as $item)
            <x-stat-card :label="$item['label']" :nilai="$item['nilai']"
                         :ikon="$item['ikon']" :warna="$item['warna']" />
        @endforeach
    </div>

    <div class="split">
        <div class="card">
            <h2>Pengaduan Terbaru</h2>

            @if ($terbaru->isEmpty())
                <x-empty-state pesan="Belum ada pengaduan yang dapat ditampilkan." />
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($terbaru as $item)
                            <tr>
                                <td class="ticket">
                                    <a href="{{ route('pengaduan.show', $item) }}">{{ $item->nomor_tiket }}</a>
                                </td>
                                <td>{{ $item->judul }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="nowrap">{{ $item->tanggal_dibuat?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Distribusi Status</h2>
            @php
                $maks = max(1, max(array_values($ringkasan['per_status'])));
            @endphp
            <div class="bar-chart">
                @foreach (\App\Enums\StatusPengaduan::cases() as $status)
                    @php
                        $nilai = $ringkasan['per_status'][$status->value];
                        $persen = (int) round(($nilai / $maks) * 100);
                    @endphp
                    <div class="bar-row">
                        <span>{{ $status->label() }}</span>
                        <span class="bar-track"><span class="bar-fill" style="width: {{ $persen }}%"></span></span>
                        <span>{{ $nilai }}</span>
                    </div>
                @endforeach
            </div>

            @if (! empty($ringkasan['per_kategori']))
                <h2 style="margin-top:22px">Kategori Teratas</h2>
                <div class="bar-chart">
                    @php
                        $maksKategori = max(1, max(array_values($ringkasan['per_kategori'])));
                    @endphp
                    @foreach ($ringkasan['per_kategori'] as $nama => $jumlah)
                        <div class="bar-row">
                            <span>{{ $nama }}</span>
                            <span class="bar-track">
                                <span class="bar-fill" style="width: {{ (int) round(($jumlah / $maksKategori) * 100) }}%"></span>
                            </span>
                            <span>{{ $jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
