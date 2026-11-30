<?php

namespace Tests\Feature;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\RiwayatPengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_memverifikasi_mengubah_status_dan_menulis_riwayat(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create(['status' => 'Menunggu']);

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/verifikasi")
            ->assertRedirect();

        $this->assertSame(StatusPengaduan::Diverifikasi, $p->fresh()->status);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_sebelumnya' => 'Menunggu',
            'status_baru' => 'Diverifikasi',
        ]);
    }

    public function test_verifikasi_kedua_kali_ditolak_tanpa_riwayat_ganda(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create(['status' => 'Menunggu']);

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/verifikasi");
        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/verifikasi")
            ->assertSessionHas('error');

        $this->assertSame(1, RiwayatPengaduan::where('id_pengaduan', $p->id_pengaduan)->count());
    }

    public function test_penolakan_wajib_alasan_dan_tersalin_ke_riwayat(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create(['status' => 'Menunggu']);

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/tolak", ['alasan' => ''])
            ->assertSessionHasErrors('alasan');

        $this->actingAs($admin)->post("/admin/pengaduan/{$p->id_pengaduan}/tolak", [
            'alasan' => 'Bukan kerusakan fasilitas',
        ])->assertRedirect();

        $this->assertSame('Bukan kerusakan fasilitas', $p->fresh()->catatan_admin);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_baru' => 'Ditolak',
            'catatan' => 'Bukan kerusakan fasilitas',
        ]);
    }

    public function test_petugas_tidak_bisa_memverifikasi(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create(['status' => 'Menunggu']);

        $this->actingAs($petugas)->post("/admin/pengaduan/{$p->id_pengaduan}/verifikasi")
            ->assertForbidden();

        $this->assertSame(StatusPengaduan::Menunggu, $p->fresh()->status);
    }
}
