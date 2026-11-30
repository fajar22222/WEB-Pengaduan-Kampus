<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_ekspor_pdf_dan_excel_mengembalikan_berkas(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['status' => 'Selesai']);

        $this->actingAs($admin)->get('/admin/laporan/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)->get('/admin/laporan/excel')
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_tanpa_data_dan_tanggal_terbalik_tetap_berhasil(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/laporan/pdf?dari=2026-12-31&sampai=2026-01-01')
            ->assertOk();

        $this->actingAs($admin)->get('/admin/laporan/excel?status=ditolak')
            ->assertOk();
    }

    public function test_status_tidak_dikenal_menghasilkan_laporan_kosong(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['judul' => 'Aduan Yang Harus Tersaring']);

        $response = $this->actingAs($admin)->get('/admin/laporan/excel?status=ditolak')
            ->assertOk();

        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($response->baseResponse->getFile()->getPathname())
            ->getActiveSheet();

        $this->assertSame(1, $sheet->getHighestRow());
        $this->assertStringNotContainsString('Aduan Yang Harus Tersaring', $sheet->toArray()[0][2] ?? '');
    }

    public function test_ekspor_excel_menulis_teks_berbahaya_sebagai_string(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create([
            'judul' => '=1+1',
            'catatan_admin' => '=HYPERLINK("http://evil.test","klik")',
        ]);

        $response = $this->actingAs($admin)->get('/admin/laporan/excel')->assertOk();

        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($response->baseResponse->getFile()->getPathname())
            ->getActiveSheet();

        $this->assertSame(\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING, $sheet->getCell('C2')->getDataType());
        $this->assertSame('=1+1', $sheet->getCell('C2')->getValue());
        $this->assertSame(\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING, $sheet->getCell('I2')->getDataType());
        $this->assertSame('=HYPERLINK("http://evil.test","klik")', $sheet->getCell('I2')->getValue());
    }

    public function test_halaman_laporan_menampilkan_pratinjau(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        Pengaduan::factory()->create(['judul' => 'Aduan Untuk Laporan']);

        $this->actingAs($admin)->get('/admin/laporan')
            ->assertOk()
            ->assertSee('Aduan Untuk Laporan');
    }

    public function test_petugas_tidak_bisa_membuka_laporan(): void
    {
        $petugas = Pengguna::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/admin/laporan')->assertForbidden();
    }
}
