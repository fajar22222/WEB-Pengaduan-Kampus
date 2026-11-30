<?php

namespace Tests\Feature;

use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_menambah_lokasi(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/lokasi', [
            'nama_gedung' => 'Gedung A',
            'lantai_gedung' => '2',
            'nama_ruangan' => 'A201',
            'deskripsi' => 'Ruang kelas',
        ])->assertRedirect(route('admin.lokasi.index'));

        $this->assertDatabaseHas('lokasi', ['nama_ruangan' => 'A201']);
    }

    public function test_admin_bisa_mengubah_lokasi(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $lokasi = Lokasi::factory()->create(['nama_ruangan' => 'LAMA']);

        $this->actingAs($admin)->put("/admin/lokasi/{$lokasi->id_lokasi}", [
            'nama_gedung' => $lokasi->nama_gedung,
            'lantai_gedung' => $lokasi->lantai_gedung,
            'nama_ruangan' => 'BARU',
            'deskripsi' => null,
        ])->assertRedirect(route('admin.lokasi.index'));

        $this->assertDatabaseHas('lokasi', ['id_lokasi' => $lokasi->id_lokasi, 'nama_ruangan' => 'BARU']);
    }

    public function test_lokasi_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create();

        $this->actingAs($admin)->delete("/admin/lokasi/{$p->id_lokasi}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('lokasi', ['id_lokasi' => $p->id_lokasi]);
    }

    public function test_admin_bisa_menambah_dan_menghapus_kategori(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/kategori', [
            'nama_kategori' => 'Kelistrikan',
            'deskripsi' => 'Lampu dan stopkontak',
        ])->assertRedirect(route('admin.kategori.index'));

        $kategori = KategoriKerusakan::where('nama_kategori', 'Kelistrikan')->firstOrFail();

        $this->actingAs($admin)->delete("/admin/kategori/{$kategori->id_kategori}")
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseMissing('kategori_kerusakan', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_petugas_tidak_bisa_mengakses_master_lokasi(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/admin/lokasi')->assertForbidden();
    }
}
