@extends('layouts.app')

@section('title', 'Master Kategori')

@section('content')
    <div class="page-head">
        <div>
            <h1>Master Kategori</h1>
            <p class="sub">Jenis kerusakan yang dapat dipilih pelapor.</p>
        </div>
        <div class="actions">
            <a class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" href="{{ route('admin.kategori.create') }}">Tambah Kategori</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($kategori as $item)
                <tr>
                    <td>{{ $item->nama_kategori }}</td>
                    <td class="muted">{{ $item->deskripsi ?: '—' }}</td>
                    <td class="nowrap">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.kategori.edit', $item) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.kategori.destroy', $item) }}"
                              style="display:inline" data-confirm="Hapus kategori ini?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        <x-empty-state pesan="Tambahkan kategori pertama." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $kategori->links() }}
@endsection
