<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_tidak_bisa_membuka_halaman_admin(): void
    {
        $u = Pengguna::factory()->create(['peran' => 'petugas']);

        $this->actingAs($u)->get('/admin')->assertForbidden();
    }

    public function test_admin_bisa_membuka_halaman_admin(): void
    {
        $u = Pengguna::factory()->create(['peran' => 'admin']);

        $this->actingAs($u)->get('/admin')->assertOk();
    }
}
