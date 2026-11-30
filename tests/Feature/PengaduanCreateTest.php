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
            'lokasi' => $lokasi->label(),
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
            'lokasi' => '',
            'id_kategori' => 999,
            'judul' => '',
            'deskripsi' => '',
        ])->assertSessionHasErrors(['judul', 'deskripsi', 'lokasi', 'id_kategori']);

        $this->assertSame(0, Pengaduan::count());
    }

    public function test_pelapor_dapat_mengetik_lokasi_baru_dan_lokasi_dibuat_otomatis(): void
    {
        $u = Pengguna::factory()->mahasiswa()->create();
        $kategori = KategoriKerusakan::factory()->create();

        $this->actingAs($u)->post('/pengaduan', [
            'lokasi' => 'Koridor Gedung A Lantai 2',
            'id_kategori' => $kategori->id_kategori,
            'judul' => 'Lampu koridor mati',
            'deskripsi' => 'Lampu padam sejak pagi.',
        ])->assertRedirect();

        $p = Pengaduan::firstOrFail();
        $this->assertNotNull($p->id_lokasi);
        $this->assertDatabaseHas('lokasi', ['nama_gedung' => 'Koridor Gedung A Lantai 2']);
        $this->assertSame('Koridor Gedung A Lantai 2', $p->lokasi->label());
    }

    public function test_lokasi_baru_yang_sama_tidak_diduplikasi(): void
    {
        $u = Pengguna::factory()->mahasiswa()->create();
        $kategori = KategoriKerusakan::factory()->create();
        $lokasi = Lokasi::factory()->create(['nama_gedung' => 'Gedung FMIPA', 'lantai_gedung' => '1', 'nama_ruangan' => '101']);

        $this->actingAs($u)->post('/pengaduan', [
            'lokasi' => $lokasi->label(),
            'id_kategori' => $kategori->id_kategori,
            'judul' => 'Tes duplikat',
            'deskripsi' => 'Cek tidak duplikat.',
        ])->assertRedirect();

        $this->assertSame(1, Lokasi::count());
        $this->assertSame($lokasi->id_lokasi, Pengaduan::firstOrFail()->id_lokasi);
    }
}
