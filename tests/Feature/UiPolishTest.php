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

    public function test_halaman_login_memakai_layout_split_screen_shadcn(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('login-split', $html);
        $this->assertStringContainsString('login-brand', $html);
        $this->assertStringContainsString('login-panel', $html);
        $this->assertStringContainsString('login-grid-pattern', $html);
        $this->assertStringContainsString('login-mobile-brand', $html);
        $this->assertStringContainsString('SiLafKa', $html);
        $this->assertStringContainsString('Sistem Informasi Layanan Fasilitas Kampus', $html);
        $this->assertStringContainsString('Masuk ke SiLafKa', $html);
        $this->assertStringContainsString('Masukkan email dan kata sandi untuk mengakses dasbor', $html);
        $this->assertStringContainsString('Platform terpadu untuk pelaporan', $html);
        $this->assertStringContainsString('placeholder="admin@kampus.ac.id"', $html);
        $this->assertStringContainsString('Ingat sesi saya', $html);
        $this->assertStringContainsString('Lupa kata sandi?', $html);
        $this->assertStringContainsString('Hubungi pengelola SiLafKa', $html);
        $this->assertStringContainsString('data-auth-submit', $html);
        $this->assertStringContainsString('login-submit-spinner', $html);
        $this->assertStringNotContainsString('auth-card', $html);
        $this->assertSame(1, substr_count($html, '<form'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString('.login-brand {', $css);
        $this->assertStringContainsString('.login-grid-pattern {', $css);
        $this->assertStringContainsString('grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);', $css);
        $this->assertStringContainsString('#0f172a', $css);
        $this->assertStringContainsString('#e2e8f0', $css);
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
