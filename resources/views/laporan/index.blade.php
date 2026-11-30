@extends('layouts.app')

@section('title', 'Laporan Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Laporan Pengaduan</h1>
            <p class="sub">Filter data lalu unduh laporan dalam format PDF atau Excel.</p>
        </div>
        <div class="actions">
            <a class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" href="{{ route('admin.laporan.pdf', request()->query()) }}"><x-icon name="download" /> Unduh PDF</a>
            <a class="btn btn--ghost" href="{{ route('admin.laporan.excel', request()->query()) }}"><x-icon name="download" /> Unduh Excel</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="filter-bar">
        <div class="field">
            <label for="dari">Dari Tanggal</label>
            <input id="dari" name="dari" type="date" class="input" value="{{ request('dari') }}">
        </div>

        <div class="field">
            <label for="sampai">Sampai Tanggal</label>
            <input id="sampai" name="sampai" type="date" class="input" value="{{ request('sampai') }}">
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" class="input">
                <option value="">Semua status</option>
                @foreach ($statusPeta as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" class="input">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id_kategori }}" @selected(request('id_kategori') == $item->id_kategori)>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="id_lokasi">Lokasi</label>
            <select id="id_lokasi" name="id_lokasi" class="input">
                <option value="">Semua lokasi</option>
                @foreach ($lokasi as $item)
                    <option value="{{ $item->id_lokasi }}" @selected(request('id_lokasi') == $item->id_lokasi)>
                        {{ $item->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="actions">
            <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Terapkan</button>
            <a class="btn btn--ghost" href="{{ route('admin.laporan.index') }}">Reset</a>
        </div>
    </form>

    <div class="stat-grid">
        <x-stat-card label="Total Data" :nilai="$ringkasan['total']" />
        @foreach (\App\Enums\StatusPengaduan::cases() as $status)
            <x-stat-card :label="$status->label()" :nilai="$ringkasan['per_status'][$status->value]" />
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>No. Tiket</th>
                <th>Judul</th>
                <th>Pelapor</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($preview as $item)
                <tr>
                    <td class="ticket">{{ $item->nomor_tiket }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->pelapor?->nama ?? '—' }}</td>
                    <td>{{ $item->lokasi?->label() ?? '—' }}</td>
                    <td>{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                    <td><x-status-badge :status="$item->status" /></td>
                    <td class="nowrap">{{ $item->tanggal_dibuat?->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state pesan="Tidak ada data yang cocok dengan filter." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <p class="sub" style="margin-top:10px">Pratinjau menampilkan maksimal 20 baris; berkas unduhan memuat seluruh data terfilter.</p>
@endsection
