<?php

namespace Tests\Feature;

use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_status_dan_kata_kunci(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['status' => 'Menunggu', 'judul' => 'AC rusak']);
        Pengaduan::factory()->create(['status' => 'Selesai', 'judul' => 'Lampu mati']);

        $this->actingAs($admin)->get('/admin/pengaduan?status=Menunggu&q=AC')
            ->assertSee('AC rusak')
            ->assertDontSee('Lampu mati');
    }

    public function test_filter_kategori_dan_lokasi(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $lokasiA = Lokasi::factory()->create(['nama_ruangan' => 'UNIK-A']);
        $lokasiB = Lokasi::factory()->create(['nama_ruangan' => 'UNIK-B']);
        Pengaduan::factory()->create(['id_lokasi' => $lokasiA->id_lokasi, 'judul' => 'Aduan Lokasi A']);
        Pengaduan::factory()->create(['id_lokasi' => $lokasiB->id_lokasi, 'judul' => 'Aduan Lokasi B']);

        $this->actingAs($admin)->get("/admin/pengaduan?id_lokasi={$lokasiA->id_lokasi}")
            ->assertSee('Aduan Lokasi A')
            ->assertDontSee('Aduan Lokasi B');
    }

    public function test_bukan_admin_tidak_bisa_membuka(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/admin/pengaduan')->assertForbidden();
    }
}
