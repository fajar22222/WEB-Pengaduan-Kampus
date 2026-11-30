<?php

namespace App\Services;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\RiwayatPengaduan;

class AuditLogService
{
    public function catat(
        Pengaduan $pengaduan,
        ?StatusPengaduan $dari,
        StatusPengaduan $ke,
        Pengguna $aktor,
        ?string $catatan = null,
    ): RiwayatPengaduan {
        return RiwayatPengaduan::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_pengguna' => $aktor->id_pengguna,
            'status_sebelumnya' => $dari?->value,
            'status_baru' => $ke->value,
            'catatan' => $catatan,
            'tanggal_perubahan' => now(),
        ]);
    }
}
