<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiPolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_dasbor_memakai_tiga_warna_kartu_dan_ikon_vektor(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $html = $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->getContent();

        preg_match_all('/stat--([a-z]+)/', $html, $cocokan);
        $warna = array_values(array_unique($cocokan[1]));
        sort($warna);

        $this->assertSame(['amber', 'navy', 'teal'], $warna);
        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString('aria-hidden="true"', $html);
        $this->assertStringNotContainsString('&#9776;', $html);
    }

    public function test_dasbor_memakai_shell_bergrup_dan_empat_kartu_statistik(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['judul' => 'Aduan Untuk Tampilan']);

        $html = $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('app-frame', $html);
        $this->assertStringContainsString('workspace-label', $html);
        $this->assertStringContainsString('Selamat datang', $html);
        $this->assertSame(4, substr_count($html, 'class="stat stat--'));
        $this->assertStringContainsString('Aduan Terbaru', $html);
        $this->assertStringNotContainsString('Ringkasan Kategori', $html);
        $this->assertStringContainsString('table-responsive', $html);
        $this->assertGreaterThanOrEqual(5, substr_count($html, 'col-nowrap'));
        $this->assertStringContainsString('sidebar-scroll', $html);
        $this->assertStringContainsString('panel--fill', $html);

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString('overflow-x: hidden;', $css);
        $this->assertStringContainsString('box-sizing: border-box;', $css);
        $this->assertStringContainsString('.sidebar-scroll {', $css);
        $this->assertStringContainsString('max-width: none;', $css);
        $this->assertStringContainsString('.panel--fill {', $css);
    }

    public function test_halaman_login_menampilkan_akun_dosen(): void
    {
        $this->get('/login')->assertSee('citra@gmail.com');
    }

    public function test_halaman_login_memakai_kartu_tunggal_dengan_palet_slate(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('login-page', $html);
        $this->assertStringContainsString('login-sky', $html);
        $this->assertStringContainsString('login-ambient', $html);
        $this->assertStringContainsString('login-brand', $html);
        $this->assertStringContainsString('login-card', $html);
        $this->assertStringContainsString('login-card-icon', $html);
        $this->assertStringContainsString('Masuk dengan email', $html);
        $this->assertStringContainsString('SiLafKa', $html);
        $this->assertStringContainsString('placeholder="admin@kampus.ac.id"', $html);
        $this->assertStringContainsString('Ingat sesi saya', $html);
        $this->assertStringContainsString('Lupa kata sandi?', $html);
        $this->assertStringContainsString('Atau masuk sebagai akun demo', $html);
        $this->assertStringContainsString('data-auth-submit', $html);
        $this->assertStringContainsString('login-submit-spinner', $html);
        $this->assertSame(4, substr_count($html, 'login-demo-btn'));
        $this->assertStringNotContainsString('login-split', $html);
        $this->assertStringNotContainsString('login-clouds', $html);
        $this->assertStringContainsString('href="'.route('register').'"', $html);
        $this->assertStringContainsString('Buat akun', $html);
        $this->assertSame(1, substr_count($html, '<form'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString('.login-card {', $css);
        $this->assertStringContainsString('.login-ambient {', $css);
        $this->assertStringContainsString('#f8fafc', $css);
        $this->assertStringContainsString('#e2e8f0', $css);
        $this->assertStringContainsString('#94a3b8', $css);
        $this->assertStringContainsString('#1e293b', $css);
        $this->assertStringContainsString('.login-submit-spinner {', $css);
        $this->assertStringContainsString('.login-submit.is-loading .login-submit-spinner {', $css);
    }

    public function test_login_gagal_menampilkan_error_di_bawah_field(): void
    {
        $pengguna = Pengguna::factory()->create(['password' => 'benar123']);

        $this->from('/login')->post('/login', [
            'email' => $pengguna->email,
            'password' => 'salah',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('Email atau kata sandi tidak sesuai.', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('login-error', $html);
    }

    public function test_login_mendukung_ingat_saya(): void
    {
        $pengguna = Pengguna::factory()->admin()->create(['password' => 'rahasia123']);

        $this->post('/login', [
            'email' => $pengguna->email,
            'password' => 'rahasia123',
            'remember' => '1',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertNotNull($pengguna->fresh()->getRememberToken());
    }

    public function test_gambar_latar_kampus_tersedia(): void
    {
        $this->assertFileExists(public_path('images/kampus.jpg'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString("url('/images/kampus.jpg')", $css);
    }

    public function test_halaman_login_memakai_toggle_kata_sandi_dan_akun_demo(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('data-password-toggle', $html);
        $this->assertStringContainsString('data-demo-email', $html);
        $this->assertStringContainsString('aria-label="Tampilkan kata sandi"', $html);
        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringNotContainsString('auth-card', $html);
    }
}
