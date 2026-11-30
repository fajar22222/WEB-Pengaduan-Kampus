<?php

namespace App\Services;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;

class PengaduanService
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function buat(Pengguna $pelapor, array $data): Pengaduan
    {
        return DB::transaction(function () use ($pelapor, $data) {
            $pengaduan = Pengaduan::create([
                'id_pengguna' => $pelapor->id_pengguna,
                'id_kategori' => $data['id_kategori'],
                'id_lokasi' => $data['id_lokasi'],
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'status' => StatusPengaduan::Menunggu->value,
            ]);

            $this->audit->catat($pengaduan, null, StatusPengaduan::Menunggu, $pelapor);

            return $pengaduan;
        });
    }
}
