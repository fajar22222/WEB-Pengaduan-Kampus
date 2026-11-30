@extends('layouts.app')

@section('title', 'Master Lokasi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Master Lokasi</h1>
            <p class="sub">Gedung, lantai, dan ruangan yang dapat dipilih pelapor.</p>
        </div>
        <div class="actions">
            <a class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" href="{{ route('admin.lokasi.create') }}">Tambah Lokasi</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>Gedung</th>
                <th>Lantai</th>
                <th>Ruangan</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($lokasi as $item)
                <tr>
                    <td>{{ $item->nama_gedung }}</td>
                    <td>{{ $item->lantai_gedung }}</td>
                    <td>{{ $item->nama_ruangan }}</td>
                    <td class="muted">{{ $item->deskripsi ?: '—' }}</td>
                    <td class="nowrap">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.lokasi.edit', $item) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.lokasi.destroy', $item) }}"
                              style="display:inline" data-confirm="Hapus lokasi ini?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty-state pesan="Tambahkan lokasi pertama." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $lokasi->links() }}
@endsection
