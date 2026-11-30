<?php

namespace Database\Factories;

use App\Models\Lokasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lokasi>
 */
class LokasiFactory extends Factory
{
    protected $model = Lokasi::class;

    public function definition(): array
    {
        return [
            'nama_gedung' => 'Gedung '.fake()->randomElement(['A', 'B', 'C', 'D']),
            'lantai_gedung' => (string) fake()->numberBetween(1, 4),
            'nama_ruangan' => strtoupper(fake()->bothify('??###')),
            'deskripsi' => fake()->optional()->sentence(),
        ];
    }
}
