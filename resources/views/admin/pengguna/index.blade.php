@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
    <div class="page-head">
        <div>
            <h1>Manajemen Akun</h1>
            <p class="sub">Akun mahasiswa, dosen, petugas, dan admin sarpras.</p>
        </div>
        <div class="actions">
            <a class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" href="{{ route('admin.pengguna.create') }}">Tambah Akun</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>NIM / NIP</th>
                <th>Peran</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($pengguna as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->nomor_induk ?: '—' }}</td>
                    <td><span class="badge badge--peran">{{ $item->labelPeran() }}</span></td>
                    <td class="nowrap">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.pengguna.edit', $item) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $item) }}"
                              style="display:inline" data-confirm="Hapus akun ini?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty-state pesan="Tambahkan akun pertama." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $pengguna->links() }}
@endsection
