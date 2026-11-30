<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan</title>
    <style>
        body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 9px; color: #1f2937; }
        h1 { font-size: 16px; color: #1e3a5f; margin: 0 0 4px; }
        h2 { font-size: 11px; color: #1e3a5f; margin: 14px 0 6px; }
        p { margin: 0 0 6px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #bfc9d4; padding: 4px 5px; text-align: left; vertical-align: top; }
        th { background: #eef2f7; color: #1e3a5f; font-size: 8px; }
        .footer { margin-top: 14px; border-top: 1px solid #bfc9d4; padding-top: 4px; color: #64748b; }
        .ringkasan td { border: 0; padding: 2px 8px 2px 0; }
    </style>
</head>
<body>
<h1>Laporan Pengaduan Fasilitas Kampus</h1>
<p class="muted">Dicetak pada {{ now()->format('d/m/Y H:i') }} · Total {{ $ringkasan['total'] }} pengaduan</p>

@if (! empty(array_filter($filter)))
    <p>
        Filter:
        @if (! empty($filter['dari'])) Dari {{ $filter['dari'] }} @endif
        @if (! empty($filter['sampai'])) Sampai {{ $filter['sampai'] }} @endif
        @if (! empty($filter['status'])) Status {{ $filter['status'] }} @endif
    </p>
@endif

<h2>Ringkasan per Status</h2>
<table class="ringkasan">
    @foreach (\App\Enums\StatusPengaduan::cases() as $status)
        <tr>
            <td>{{ $status->label() }}</td>
            <td>{{ $ringkasan['per_status'][$status->value] }}</td>
        </tr>
    @endforeach
</table>

<h2>Detail Pengaduan</h2>
<table>
    <thead>
    <tr>
        <th>No</th>
        <th>No. Tiket</th>
        <th>Judul</th>
        <th>Pelapor</th>
        <th>Lokasi</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($pengaduan as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nomor_tiket }}</td>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->pelapor?->nama ?? '-' }}</td>
            <td>{{ $item->lokasi?->label() ?? '-' }}</td>
            <td>{{ $item->status->label() }}</td>
            <td>{{ $item->tanggal_dibuat?->format('d/m/Y H:i') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Tidak ada data yang cocok dengan filter.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="footer">Sistem Pengaduan &amp; Monitoring Fasilitas Kampus</div>
</body>
</html>
