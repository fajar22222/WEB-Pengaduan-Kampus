@extends('layouts.app')

@section('title', 'Audit Log')

@section('content')
    <div class="page-head">
        <div>
            <h1>Audit Log</h1>
            <p class="sub">Catatan otomatis setiap perubahan status pengaduan.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.audit.index') }}" class="filter-bar">
        <div class="field">
            <label for="id_pengaduan">ID Pengaduan</label>
            <input id="id_pengaduan" name="id_pengaduan" type="number" class="input"
                   value="{{ request('id_pengaduan') }}" placeholder="Semua pengaduan">
        </div>

        <div class="field field--grow">
            <label for="q">Catatan</label>
            <input id="q" name="q" class="input" value="{{ request('q') }}"
                   placeholder="Cari kata dalam catatan">
        </div>

        <div class="actions">
            <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Terapkan</button>
            <a class="btn btn--ghost" href="{{ route('admin.audit.index') }}">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>Waktu</th>
                <th>No. Tiket</th>
                <th>Aktor</th>
                <th>Perubahan Status</th>
                <th>Catatan</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($riwayat as $item)
                <tr>
                    <td class="nowrap">{{ $item->tanggal_perubahan?->format('d/m/Y H:i') }}</td>
                    <td class="ticket">
                        @if ($item->pengaduan)
                            <a href="{{ route('pengaduan.show', $item->pengaduan) }}">
                                {{ $item->pengaduan->nomor_tiket }}
                            </a>
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $item->pengguna?->nama ?? 'Sistem' }}</td>
                    <td class="nowrap">
                        @if ($item->status_sebelumnya)
                            <x-status-badge :status="$item->status_sebelumnya" />
                            &rarr;
                        @endif
                        <x-status-badge :status="$item->status_baru" />
                    </td>
                    <td>{{ $item->catatan ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty-state pesan="Belum ada entri audit." />
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $riwayat->links() }}
@endsection
