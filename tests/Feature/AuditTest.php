<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\RiwayatPengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_melihat_riwayat_lintas_aduan(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create();
        RiwayatPengaduan::factory()->create([
            'id_pengaduan' => $p->id_pengaduan,
            'catatan' => 'Catatan audit unik',
        ]);

        $this->actingAs($admin)->get('/admin/audit')
            ->assertSee('Catatan audit unik')
            ->assertSee($p->nomor_tiket);
    }

    public function test_admin_bisa_memfilter_audit(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $p = Pengaduan::factory()->create();
        RiwayatPengaduan::factory()->create([
            'id_pengaduan' => $p->id_pengaduan,
            'catatan' => 'FilterUnik',
        ]);
        RiwayatPengaduan::factory()->create(['catatan' => 'YangTersaring']);

        $this->actingAs($admin)->get("/admin/audit?id_pengaduan={$p->id_pengaduan}")
            ->assertSee('FilterUnik')
            ->assertDontSee('YangTersaring');
    }

    public function test_pelapor_tidak_bisa_membuka_audit(): void
    {
        $dosen = Pengguna::factory()->dosen()->create();

        $this->actingAs($dosen)->get('/admin/audit')->assertForbidden();
    }
}
