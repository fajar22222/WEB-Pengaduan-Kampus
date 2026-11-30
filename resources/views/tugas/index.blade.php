@extends('layouts.app')

@section('title', 'Tugas Saya')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tugas Saya</h1>
            <p class="sub">Pengaduan yang didisposisikan kepada Anda dan masih berstatus Diproses.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>No. Tiket</th>
                <th>Judul</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Pelapor</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($tugas as $item)
                <tr>
                    <td class="ticket">{{ $item->nomor_tiket }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->lokasi?->label() ?? '—' }}</td>
                    <td>{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                    <td>{{ $item->pelapor?->nama ?? '—' }}</td>
                    <td class="nowrap">{{ $item->tanggal_diperbarui?->format('d/m/Y H:i') }}</td>
                    <td class="nowrap">
                        <a class="btn btn--ghost btn--sm" href="{{ route('tugas.show', $item) }}">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state pesan="Belum ada tugas yang ditugaskan kepada Anda." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $tugas->links() }}
@endsection
