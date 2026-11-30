<?php

namespace App\Services;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use DomainException;
use Illuminate\Support\Facades\DB;

class PengaduanService
{
    private const TRANSISI = [
        'Menunggu' => ['Diverifikasi', 'Ditolak'],
        'Diverifikasi' => ['Diproses'],
        'Diproses' => ['Selesai'],
    ];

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

    public function verifikasi(Pengaduan $pengaduan, Pengguna $admin): void
    {
        $this->transisi($pengaduan, StatusPengaduan::Diverifikasi, $admin);
    }

    public function tolak(Pengaduan $pengaduan, Pengguna $admin, string $alasan): void
    {
        $this->transisi(
            $pengaduan,
            StatusPengaduan::Ditolak,
            $admin,
            $alasan,
            function (Pengaduan $baris) use ($alasan) {
                $baris->catatan_admin = $alasan;
            }
        );
    }

    public function disposisi(Pengaduan $pengaduan, Pengguna $admin, Pengguna $petugas): void
    {
        $this->transisi(
            $pengaduan,
            StatusPengaduan::Diproses,
            $admin,
            null,
            function (Pengaduan $baris) use ($petugas) {
                $baris->id_petugas = $petugas->id_pengguna;
            }
        );
    }

    public function selesaikan(Pengaduan $pengaduan, Pengguna $petugas, ?string $catatan): void
    {
        $this->transisi($pengaduan, StatusPengaduan::Selesai, $petugas, $catatan);
    }

    public function ubahStatus(
        Pengaduan $pengaduan,
        StatusPengaduan $ke,
        Pengguna $aktor,
        ?string $catatan = null,
        ?int $idPetugas = null,
    ): void {
        DB::transaction(function () use ($pengaduan, $ke, $aktor, $catatan, $idPetugas) {
            $baris = Pengaduan::whereKey($pengaduan->id_pengaduan)->lockForUpdate()->firstOrFail();
            $dari = $baris->status;

            if ($dari === $ke) {
                return;
            }

            $baris->status = $ke->value;
            $baris->tanggal_diperbarui = now();

            if ($idPetugas !== null) {
                $baris->id_petugas = $idPetugas;
            }

            if ($ke === StatusPengaduan::Ditolak && filled($catatan)) {
                $baris->catatan_admin = $catatan;
            }

            $baris->save();

            $this->audit->catat($baris, $dari, $ke, $aktor, $catatan);
        });
    }

    private function transisi(
        Pengaduan $pengaduan,
        StatusPengaduan $ke,
        Pengguna $aktor,
        ?string $catatan = null,
        ?callable $sebelumSimpan = null,
    ): void {
        DB::transaction(function () use ($pengaduan, $ke, $aktor, $catatan, $sebelumSimpan) {
            $baris = Pengaduan::whereKey($pengaduan->id_pengaduan)->lockForUpdate()->firstOrFail();
            $dari = $baris->status;

            if (! in_array($ke->value, self::TRANSISI[$dari->value] ?? [], true)) {
                throw new DomainException(
                    "Transisi dari {$dari->label()} ke {$ke->label()} tidak sah."
                );
            }

            $baris->status = $ke->value;
            $baris->tanggal_diperbarui = now();

            if ($sebelumSimpan) {
                $sebelumSimpan($baris);
            }

            $baris->save();

            $this->audit->catat($baris, $dari, $ke, $aktor, $catatan);
        });
    }
}
