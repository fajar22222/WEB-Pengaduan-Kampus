<?php

namespace Tests\Feature;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_hanya_melihat_tugas_miliknya(): void
    {
        $a = Pengguna::factory()->petugas()->create();
        $b = Pengguna::factory()->petugas()->create();
        Pengaduan::factory()->create([
            'status' => 'Diproses', 'id_petugas' => $a->id_pengguna, 'judul' => 'Tugas A',
        ]);
        Pengaduan::factory()->create([
            'status' => 'Diproses', 'id_petugas' => $b->id_pengguna, 'judul' => 'Tugas B',
        ]);

        $this->actingAs($a)->get('/tugas')
            ->assertSee('Tugas A')
            ->assertDontSee('Tugas B');
    }

    public function test_menyelesaikan_tugas_menulis_status_dan_riwayat(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create([
            'status' => 'Diproses',
            'id_petugas' => $petugas->id_pengguna,
        ]);

        $this->actingAs($petugas)->post("/tugas/{$p->id_pengaduan}/selesai", [
            'catatan' => 'Sudah diganti',
        ])->assertRedirect(route('tugas.index'));

        $this->assertSame(StatusPengaduan::Selesai, $p->fresh()->status);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_baru' => 'Selesai',
            'catatan' => 'Sudah diganti',
        ]);
    }

    public function test_petugas_tidak_bisa_menyelesaikan_tugas_orang_lain(): void
    {
        $a = Pengguna::factory()->petugas()->create();
        $b = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create([
            'status' => 'Diproses',
            'id_petugas' => $b->id_pengguna,
        ]);

        $this->actingAs($a)->post("/tugas/{$p->id_pengaduan}/selesai")->assertForbidden();

        $this->assertSame(StatusPengaduan::Diproses, $p->fresh()->status);
    }

    public function test_mahasiswa_tidak_bisa_membuka_daftar_tugas(): void
    {
        $mhs = Pengguna::factory()->mahasiswa()->create();

        $this->actingAs($mhs)->get('/tugas')->assertForbidden();
    }
}
