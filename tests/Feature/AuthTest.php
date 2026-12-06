<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_bisa_login_dan_diarahkan_ke_dasbor(): void
    {
        $u = Pengguna::factory()->admin()->create(['email' => 'a@kampus.test', 'password' => 'rahasia']);

        $this->post('/login', ['email' => 'a@kampus.test', 'password' => 'rahasia'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($u);
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        Pengguna::factory()->create(['email' => 'a@kampus.test', 'password' => 'rahasia']);

        $this->from('/login')
            ->post('/login', ['email' => 'a@kampus.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pengguna_bisa_logout(): void
    {
        $u = Pengguna::factory()->create();

        $this->actingAs($u)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
