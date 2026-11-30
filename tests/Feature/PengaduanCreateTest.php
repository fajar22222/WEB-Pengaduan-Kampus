<?php

namespace Tests\Feature;

use App\Enums\StatusPengaduan;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_membuat_aduan_dan_audit_pertama_tercatat(): void
    {
        $u = Pengguna::factory()->mahasiswa()->create();
        $lokasi = Lokasi::factory()->create();
        $kategori = KategoriKerusakan::factory()->create();

        $this->actingAs($u)->post('/pengaduan', [
            'id_lokasi' => $lokasi->id_lokasi,
            'id_kategori' => $kategori->id_kategori,
            'judul' => 'AC bocor',
            'deskripsi' => 'Air menetes di meja.',
        ])->assertRedirect();

        $p = Pengaduan::firstOrFail();

        $this->assertSame(StatusPengaduan::Menunggu, $p->status);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_sebelumnya' => null,
            'status_baru' => 'Menunggu',
            'id_pengguna' => $u->id_pengguna,
        ]);
    }

    public function test_pelapor_hanya_melihat_aduan_miliknya(): void
    {
        $a = Pengguna::factory()->dosen()->create();
        $b = Pengguna::factory()->dosen()->create();
        Pengaduan::factory()->create(['id_pengguna' => $a->id_pengguna, 'judul' => 'Punya A']);
        Pengaduan::factory()->create(['id_pengguna' => $b->id_pengguna, 'judul' => 'Punya B']);

        $this->actingAs($a)->get('/pengaduan')
            ->assertSee('Punya A')
            ->assertDontSee('Punya B');
    }

    public function test_petugas_tidak_bisa_membuat_aduan(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/pengaduan/create')->assertForbidden();
    }

    public function test_judul_wajib_diisi(): void
    {
        $u = Pengguna::factory()->mahasiswa()->create();

        $this->actingAs($u)->post('/pengaduan', [
            'id_lokasi' => 999,
            'id_kategori' => 999,
            'judul' => '',
            'deskripsi' => '',
        ])->assertSessionHasErrors(['judul', 'deskripsi', 'id_lokasi', 'id_kategori']);

        $this->assertSame(0, Pengaduan::count());
    }
}
