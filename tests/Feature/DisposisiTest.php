<?php

namespace Tests\Feature;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisposisiTest extends TestCase
{
    use RefreshDatabase;

    public function test_disposisi_menetapkan_petugas_dan_status_diproses(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $petugas = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create(['status' => 'Diverifikasi']);

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/disposisi", [
            'id_petugas' => $petugas->id_pengguna,
        ])->assertRedirect();

        $p->refresh();

        $this->assertSame(StatusPengaduan::Diproses, $p->status);
        $this->assertSame($petugas->id_pengguna, $p->id_petugas);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_sebelumnya' => 'Diverifikasi',
            'status_baru' => 'Diproses',
        ]);
    }

    public function test_hanya_akun_petugas_yang_bisa_didisposisikan(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $dosen = Pengguna::factory()->dosen()->create();
        $p = Pengaduan::factory()->create(['status' => 'Diverifikasi']);

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/disposisi", [
            'id_petugas' => $dosen->id_pengguna,
        ])->assertSessionHasErrors('id_petugas');

        $this->assertSame(StatusPengaduan::Diverifikasi, $p->fresh()->status);
    }

    public function test_disposisi_pada_status_salah_ditolak(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $petugas = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create(['status' => 'Menunggu']);

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/disposisi", [
            'id_petugas' => $petugas->id_pengguna,
        ])->assertSessionHas('error');

        $this->assertSame(StatusPengaduan::Menunggu, $p->fresh()->status);
    }
}
