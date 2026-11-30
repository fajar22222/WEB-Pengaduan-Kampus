<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_melihat_hitungan_semua_status(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->count(2)->create(['status' => 'Menunggu']);
        Pengaduan::factory()->create(['status' => 'Selesai']);

        $this->actingAs($admin)->get('/dashboard')
            ->assertViewHas('ringkasan', fn ($r) => $r['total'] === 3 && $r['per_status']['Menunggu'] === 2);
    }

    public function test_pelapor_hanya_menghitung_aduannya(): void
    {
        $a = Pengguna::factory()->mahasiswa()->create();
        Pengaduan::factory()->create(['id_pengguna' => $a->id_pengguna]);
        Pengaduan::factory()->count(2)->create();

        $this->actingAs($a)->get('/dashboard')
            ->assertViewHas('ringkasan', fn ($r) => $r['total'] === 1);
    }

    public function test_petugas_hanya_menghitung_tugasnya(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();
        Pengaduan::factory()->create([
            'status' => 'Diproses', 'id_petugas' => $petugas->id_pengguna,
        ]);
        Pengaduan::factory()->create(['status' => 'Diproses']);

        $this->actingAs($petugas)->get('/dashboard')
            ->assertViewHas('ringkasan', fn ($r) => $r['total'] === 1);
    }
}
