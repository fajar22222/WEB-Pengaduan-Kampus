<?php

namespace Database\Factories;

use App\Models\KategoriKerusakan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KategoriKerusakan>
 */
class KategoriKerusakanFactory extends Factory
{
    protected $model = KategoriKerusakan::class;

    public function definition(): array
    {
        return [
            'nama_kategori' => ucfirst(fake()->unique()->words(2, true)),
            'deskripsi' => fake()->optional()->sentence(),
        ];
    }
}
