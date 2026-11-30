<?php

namespace Database\Factories;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\RiwayatPengaduan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiwayatPengaduan>
 */
class RiwayatPengaduanFactory extends Factory
{
    protected $model = RiwayatPengaduan::class;

    public function definition(): array
    {
        return [
            'id_pengaduan' => Pengaduan::factory(),
            'id_pengguna' => Pengguna::factory(),
            'status_sebelumnya' => null,
            'status_baru' => StatusPengaduan::Menunggu->value,
            'catatan' => null,
            'tanggal_perubahan' => now(),
        ];
    }
}
