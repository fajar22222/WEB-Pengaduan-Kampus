<?php

namespace App\Services;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Builder;

class LaporanService
{
    /** @param array<string, mixed> $filter */
    public function filter(array $filter): Builder
    {
        $query = Pengaduan::with(['pelapor', 'lokasi', 'kategori', 'petugas']);

        $dari = $filter['dari'] ?? null;
        $sampai = $filter['sampai'] ?? null;

        if ($dari && $sampai && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        if ($dari) {
            $query->whereDate('tanggal_dibuat', '>=', $dari);
        }

        if ($sampai) {
            $query->whereDate('tanggal_dibuat', '<=', $sampai);
        }

        if (! empty($filter['status']) && in_array($filter['status'], StatusPengaduan::peta(), true)) {
            $query->where('status', $filter['status']);
        }

        if (! empty($filter['id_kategori'])) {
            $query->where('id_kategori', $filter['id_kategori']);
        }

        if (! empty($filter['id_lokasi'])) {
            $query->where('id_lokasi', $filter['id_lokasi']);
        }

        return $query;
    }

    /** @param array<string, mixed> $filter
     *  @return array<string, mixed>
     */
    public function ringkasan(array $filter): array
    {
        $perStatus = [];

        foreach (StatusPengaduan::cases() as $status) {
            $perStatus[$status->value] = (clone $this->filter($filter))
                ->where('status', $status->value)
                ->count();
        }

        return [
            'total' => (clone $this->filter($filter))->count(),
            'per_status' => $perStatus,
        ];
    }
}
