<?php

namespace Tests\Feature;

use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_menghasilkan_data_demo_konsisten(): void
    {
        $this->seed();

        $this->assertSame(6, Pengguna::count());
        $this->assertSame(5, Lokasi::count());
        $this->assertSame(4, KategoriKerusakan::count());
        $this->assertSame(12, Pengaduan::count());

        foreach (Pengaduan::all() as $p) {
            $this->assertGreaterThanOrEqual(1, $p->riwayat()->count());
        }
    }

    public function test_seeder_tidak_menimpa_database_yang_sudah_berisi(): void
    {
        Pengguna::factory()->admin()->create(['email' => 'admin@gmail.com']);

        $this->seed();

        $this->assertSame(1, Pengguna::count());
    }
}
