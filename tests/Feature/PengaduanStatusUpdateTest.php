<?php

namespace Tests\Feature;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanStatusUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_mengubah_status_pengaduan_dan_riwayat_tercatat(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create(['status' => StatusPengaduan::Menunggu->value]);

        $this->actingAs($admin)->patch(route('admin.pengaduan.status', $p), [
            'status' => 'Diproses',
            'catatan' => 'Dipercepat oleh admin',
        ])->assertRedirect();

        $p->refresh();
        $this->assertSame(StatusPengaduan::Diproses, $p->status);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_sebelumnya' => 'Menunggu',
            'status_baru' => 'Diproses',
            'id_pengguna' => $admin->id_pengguna,
            'catatan' => 'Dipercepat oleh admin',
        ]);
    }

    public function test_non_admin_tidak_boleh_mengubah_status(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();
        $p = Pengaduan::factory()->create(['status' => StatusPengaduan::Menunggu->value]);

        $this->actingAs($petugas)->patch(route('admin.pengaduan.status', $p), [
            'status' => 'Selesai',
        ])->assertForbidden();

        $this->assertSame(StatusPengaduan::Menunggu, $p->fresh()->status);
    }
}
