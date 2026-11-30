<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_register_dapat_diakses_tamu(): void
    {
        $html = $this->get(route('register'))->assertOk()->getContent();

        $this->assertStringContainsString('Buat akun SiLafKa', $html);
        $this->assertStringContainsString('name="nama"', $html);
        $this->assertStringContainsString('name="email"', $html);
        $this->assertStringContainsString('name="nomor_induk"', $html);
        $this->assertStringContainsString('name="peran"', $html);
        $this->assertStringContainsString('name="password"', $html);
        $this->assertStringContainsString('name="password_confirmation"', $html);
        $this->assertStringContainsString('value="mahasiswa"', $html);
        $this->assertStringContainsString('value="dosen"', $html);
        $this->assertStringNotContainsString('value="admin"', $html);
        $this->assertStringNotContainsString('value="petugas"', $html);
        $this->assertStringContainsString('href="'.route('login').'"', $html);
    }

    public function test_mahasiswa_dapat_mendaftar_dan_langsung_masuk(): void
    {
        $respon = $this->post(route('register.store'), [
            'nama' => 'Sinta Mahasiswa',
            'email' => 'sinta@kampus.ac.id',
            'nomor_induk' => '22001111',
            'peran' => 'mahasiswa',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $respon->assertRedirect(route('dashboard'));

        $pengguna = Pengguna::where('email', 'sinta@kampus.ac.id')->first();

        $this->assertNotNull($pengguna);
        $this->assertSame(Peran::Mahasiswa, $pengguna->peran);
        $this->assertSame('22001111', $pengguna->nomor_induk);
        $this->assertAuthenticatedAs($pengguna);
    }

    public function test_dosen_dapat_mendaftar(): void
    {
        $this->post(route('register.store'), [
            'nama' => 'Pak Dosen',
            'email' => 'dosen@kampus.ac.id',
            'nomor_induk' => '',
            'peran' => 'dosen',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('pengguna', [
            'email' => 'dosen@kampus.ac.id',
            'peran' => 'dosen',
            'nomor_induk' => null,
        ]);
    }

    public function test_registrasi_menolak_peran_non_pelapor(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'nama' => 'Admin Nakal',
            'email' => 'nakal@kampus.ac.id',
            'peran' => 'admin',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('peran');

        $this->assertDatabaseMissing('pengguna', ['email' => 'nakal@kampus.ac.id']);
        $this->assertGuest();
    }

    public function test_registrasi_memvalidasi_input_wajib_dan_unik(): void
    {
        Pengguna::factory()->create(['email' => 'sudah@kampus.ac.id']);

        $this->from(route('register'))->post(route('register.store'), [
            'nama' => '',
            'email' => 'sudah@kampus.ac.id',
            'peran' => 'mahasiswa',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['nama', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_pengguna_terautentikasi_dialihkan_dari_register(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->actingAs($pengguna)->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }
}
