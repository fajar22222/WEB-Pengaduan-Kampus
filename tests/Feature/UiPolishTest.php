<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiPolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_dasbor_memakai_warna_kartu_semantik_dan_ikon_vektor(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $html = $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->getContent();

        preg_match_all('/stat--([a-z]+)/', $html, $cocokan);
        $warna = array_values(array_unique($cocokan[1]));
        sort($warna);

        $this->assertSame(['amber', 'emerald', 'indigo', 'slate'], $warna);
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

    public function test_halaman_login_tidak_menampilkan_akun_demo(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringNotContainsString('data-demo-email', $html);
        $this->assertStringNotContainsString('login-demo-btn', $html);
        $this->assertStringNotContainsString('Akun demo', $html);
    }

    public function test_halaman_login_memakai_split_photo_fmipa(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('login-split', $html);
        $this->assertStringContainsString('login-photo', $html);
        $this->assertStringContainsString('login-form-panel', $html);
        $this->assertStringContainsString('gedung-utama-fmipa.jpg', $html);
        $this->assertStringContainsString('Layanan Fasilitas', $html);
        $this->assertStringContainsString('Kampus', $html);
        $this->assertStringContainsString('SILAFKA', $html);
        $this->assertStringNotContainsString('login-photo-tags', $html);
        $this->assertStringNotContainsString('# SiLafKa', $html);
        $this->assertStringContainsString('Akses Admin & Petugas', $html);
        $this->assertStringContainsString('placeholder="admin@kampus.ac.id"', $html);
        $this->assertStringContainsString('Ingat saya', $html);
        $this->assertStringContainsString('Lupa kata sandi', $html);
        $this->assertStringContainsString('data-auth-submit', $html);
        $this->assertStringContainsString('login-submit-spinner', $html);
        $this->assertStringContainsString('data-password-toggle', $html);
        $this->assertStringNotContainsString('login-demo-btn', $html);
        $this->assertStringNotContainsString('data-demo-email', $html);
        $this->assertStringNotContainsString('Pelapor tidak perlu login', $html);
        $this->assertStringNotContainsString(route('lapor.create'), $html);
        $this->assertStringNotContainsString('Cek Status', $html);
        $this->assertStringNotContainsString('Buat akun', $html);
        $this->assertSame(1, substr_count($html, '<form'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString('.login-split {', $css);
        $this->assertStringContainsString('.login-photo {', $css);
        $this->assertStringContainsString('grid-template-columns', $css);
        $this->assertStringContainsString('#1E45FB', $css);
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

    public function test_halaman_login_memakai_toggle_kata_sandi(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('data-password-toggle', $html);
        $this->assertStringContainsString('aria-label="Tampilkan kata sandi"', $html);
        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringNotContainsString('auth-card', $html);
    }
}
