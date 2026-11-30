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

    public function test_kartu_login_tidak_bersarang_dan_transparan(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'class="auth-card'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString('backdrop-filter: blur', $css);
        $this->assertStringContainsString('rgba(255, 255, 255, 0.96)', $css);
        $this->assertStringContainsString('#e4e4e7', $css);
    }

    public function test_gambar_latar_kampus_tersedia(): void
    {
        $this->assertFileExists(public_path('images/kampus.jpg'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString("url('/images/kampus.jpg')", $css);
    }

    public function test_halaman_login_memakai_kartu_tunggal_dan_toggle_kata_sandi(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('auth-card--shadcn', $html);
        $this->assertStringNotContainsString('auth-showcase', $html);
        $this->assertStringNotContainsString('auth-card--simple', $html);
        $this->assertStringContainsString('data-password-toggle', $html);
        $this->assertStringContainsString('data-demo-email', $html);
        $this->assertStringContainsString('aria-label="Tampilkan kata sandi"', $html);
        $this->assertStringContainsString('role="alert"', $html);
    }
}
