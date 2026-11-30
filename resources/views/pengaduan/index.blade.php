@extends('layouts.app')

@section('title', 'Aduan Saya')

@section('content')
    <div class="page-head">
        <div>
            <h1>Aduan Saya</h1>
            <p class="sub">Daftar pengaduan yang Anda kirim beserta status terkininya.</p>
        </div>
        <div class="actions">
            <a class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" href="{{ route('pengaduan.create') }}">Buat Pengaduan</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>No. Tiket</th>
                <th>Judul</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($pengaduan as $item)
                <tr>
                    <td class="ticket">{{ $item->nomor_tiket }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->lokasi?->label() ?? '—' }}</td>
                    <td><x-status-badge :status="$item->status" /></td>
                    <td class="nowrap">{{ $item->tanggal_dibuat?->format('d/m/Y H:i') }}</td>
                    <td class="nowrap">
                        @if (Route::has('pengaduan.show'))
                            <a class="btn btn--ghost btn--sm" href="{{ route('pengaduan.show', $item) }}">Detail</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state pesan="Kirim pengaduan pertama Anda lewat tombol Buat Pengaduan." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $pengaduan->links() }}
@endsection
