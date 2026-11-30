<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\RiwayatPengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_lain_tidak_bisa_melihat_detail(): void
    {
        $a = Pengguna::factory()->mahasiswa()->create();
        $b = Pengguna::factory()->mahasiswa()->create();
        $p = Pengaduan::factory()->create(['id_pengguna' => $a->id_pengguna]);

        $this->actingAs($b)->get("/pengaduan/{$p->id_pengaduan}")->assertForbidden();
    }

    public function test_admin_dan_petugas_tertugaskan_bisa_melihat_detail(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $petugas = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create([
            'status' => 'Diproses',
            'id_petugas' => $petugas->id_pengguna,
        ]);

        $this->actingAs($admin)->get("/pengaduan/{$p->id_pengaduan}")->assertOk();
        $this->actingAs($petugas)->get("/pengaduan/{$p->id_pengaduan}")->assertOk();
    }

    public function test_timeline_menampilkan_riwayat_dan_judul_di_escape(): void
    {
        $a = Pengguna::factory()->mahasiswa()->create();
        $p = Pengaduan::factory()->create([
            'id_pengguna' => $a->id_pengguna,
            'judul' => '<script>alert(1)</script>',
        ]);
        RiwayatPengaduan::factory()->create([
            'id_pengaduan' => $p->id_pengaduan,
            'id_pengguna' => $a->id_pengguna,
            'catatan' => 'Catatan linimasa unik',
        ]);

        $this->actingAs($a)->get("/pengaduan/{$p->id_pengaduan}")
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Catatan linimasa unik');
    }
}
