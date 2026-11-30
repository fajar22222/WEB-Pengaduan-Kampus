<?php

namespace Database\Factories;

use App\Enums\StatusPengaduan;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengaduan>
 */
class PengaduanFactory extends Factory
{
    protected $model = Pengaduan::class;

    public function definition(): array
    {
        return [
            'id_pengguna' => Pengguna::factory(),
            'id_kategori' => KategoriKerusakan::factory(),
            'id_lokasi' => Lokasi::factory(),
            'id_petugas' => null,
            'judul' => ucfirst(fake()->sentence(4)),
            'deskripsi' => fake()->paragraph(),
            'status' => StatusPengaduan::Menunggu->value,
            'catatan_admin' => null,
        ];
    }
}
