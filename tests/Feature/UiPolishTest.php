<?php

namespace Tests\Feature;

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

    public function test_halaman_login_menampilkan_akun_dosen(): void
    {
        $this->get('/login')->assertSee('citra@gmail.com');
    }
}
