<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_register_tidak_tersedia(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_pelapor_tidak_bisa_login(): void
    {
        $user = Pengguna::factory()->mahasiswa()->create([
            'password' => 'rahasia123',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_dan_petugas_tetap_bisa_login(): void
    {
        $admin = Pengguna::factory()->admin()->create(['password' => 'rahasia123']);
        $petugas = Pengguna::factory()->petugas()->create(['password' => 'rahasia123']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout');

        $this->post('/login', ['email' => $petugas->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($petugas);
    }
}
