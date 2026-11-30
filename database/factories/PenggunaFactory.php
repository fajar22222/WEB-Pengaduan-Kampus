<?php

namespace Database\Factories;

use App\Enums\Peran;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengguna>
 */
class PenggunaFactory extends Factory
{
    protected $model = Pengguna::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'nomor_induk' => null,
            'peran' => Peran::Mahasiswa->value,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['peran' => Peran::Admin->value]);
    }

    public function petugas(): static
    {
        return $this->state(fn () => ['peran' => Peran::Petugas->value]);
    }

    public function dosen(): static
    {
        return $this->state(fn () => ['peran' => Peran::Dosen->value]);
    }

    public function mahasiswa(): static
    {
        return $this->state(fn () => ['peran' => Peran::Mahasiswa->value]);
    }
}
