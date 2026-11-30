<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_ekspor_pdf_dan_excel_mengembalikan_berkas(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['status' => 'Selesai']);

        $this->actingAs($admin)->get('/admin/laporan/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)->get('/admin/laporan/excel')
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_tanpa_data_dan_tanggal_terbalik_tetap_berhasil(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/laporan/pdf?dari=2026-12-31&sampai=2026-01-01')
            ->assertOk();

        $this->actingAs($admin)->get('/admin/laporan/excel?status=ditolak')
            ->assertOk();
    }

    public function test_halaman_laporan_menampilkan_pratinjau(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['judul' => 'Aduan Untuk Laporan']);

        $this->actingAs($admin)->get('/admin/laporan')
            ->assertOk()
            ->assertSee('Aduan Untuk Laporan');
    }

    public function test_petugas_tidak_bisa_membuka_laporan(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/admin/laporan')->assertForbidden();
    }
}
