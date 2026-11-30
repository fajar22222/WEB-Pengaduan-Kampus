@extends('layouts.app')

@section('title', 'Aduan Masuk')

@section('content')
    <div class="page-head">
        <div>
            <h1>Aduan Masuk</h1>
            <p class="sub">Saring, verifikasi, dan disposisikan pengaduan yang masuk.</p>
        </div>
        <div class="actions">
            @if (Route::has('admin.laporan.pdf'))
                <a class="btn btn--ghost" href="{{ route('admin.laporan.pdf', request()->query()) }}">Ekspor PDF</a>
                <a class="btn btn--ghost" href="{{ route('admin.laporan.excel', request()->query()) }}">Ekspor Excel</a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="filter-bar">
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

        <div class="field field--grow">
            <label for="q">Kata Kunci</label>
            <input id="q" name="q" class="input" value="{{ request('q') }}"
                   placeholder="Cari judul atau deskripsi">
        </div>

        <div class="actions">
            <button class="btn" type="submit">Terapkan</button>
            <a class="btn btn--ghost" href="{{ route('admin.pengaduan.index') }}">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>No. Tiket</th>
                <th>Pelapor</th>
                <th>Judul</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($pengaduan as $item)
                <tr>
                    <td class="ticket">{{ $item->nomor_tiket }}</td>
                    <td>{{ $item->pelapor?->nama ?? '—' }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->lokasi?->label() ?? '—' }}</td>
                    <td>{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                    <td><x-status-badge :status="$item->status" /></td>
                    <td class="nowrap">{{ $item->tanggal_dibuat?->format('d/m/Y H:i') }}</td>
                    <td class="nowrap">
                        <a class="btn btn--ghost btn--sm" href="{{ route('pengaduan.show', $item) }}">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <x-empty-state pesan="Tidak ada pengaduan yang cocok dengan filter." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $pengaduan->links() }}
@endsection
