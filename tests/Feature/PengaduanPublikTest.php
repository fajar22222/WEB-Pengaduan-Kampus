<?php

namespace Tests\Feature;

use App\Enums\StatusPengaduan;
use App\Models\KategoriKerusakan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_publik_dapat_mengirim_pengaduan_tanpa_login(): void
    {
        $kategori = KategoriKerusakan::factory()->create();

        $res = $this->post('/lapor', [
            'nama' => 'Sari Mahasiswa',
            'email' => 'sari@kampus.test',
            'nomor_induk' => '22001',
            'peran' => 'mahasiswa',
            'lokasi' => 'Koridor Gedung A',
            'id_kategori' => $kategori->id_kategori,
            'judul' => 'Lampu mati',
            'deskripsi' => 'Lampu koridor mati total.',
        ]);

        $p = Pengaduan::firstOrFail();
        $res->assertRedirect(route('lapor.sukses', $p->nomor_tiket));
        $this->assertSame(StatusPengaduan::Menunggu, $p->status);
        $this->assertDatabaseHas('pengguna', ['email' => 'sari@kampus.test', 'peran' => 'mahasiswa']);
        $this->assertDatabaseHas('riwayat_pengaduan', [
            'id_pengaduan' => $p->id_pengaduan,
            'status_baru' => 'Menunggu',
        ]);
    }

    public function test_submit_publik_memakai_pengguna_existing_berdasarkan_email(): void
    {
        $kategori = KategoriKerusakan::factory()->create();
        $u = Pengguna::factory()->mahasiswa()->create(['email' => 'sama@kampus.test']);

        $this->post('/lapor', [
            'nama' => 'Nama Beda',
            'email' => 'sama@kampus.test',
            'peran' => 'mahasiswa',
            'lokasi' => 'Gedung B',
            'id_kategori' => $kategori->id_kategori,
            'judul' => 'AC rusak',
            'deskripsi' => 'Tidak dingin.',
        ])->assertRedirect();

        $this->assertSame(1, Pengguna::where('email', 'sama@kampus.test')->count());
        $this->assertSame($u->id_pengguna, Pengaduan::firstOrFail()->id_pengguna);
    }

    public function test_halaman_lapor_publik_dapat_diakses_tanpa_login(): void
    {
        $this->get('/lapor')->assertOk()->assertSee('Lapor Kerusakan');
    }

    public function test_halaman_utama_menampilkan_form_pelaporan_tanpa_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Layanan Pelaporan Publik')
            ->assertSee('Lapor Kerusakan Fasilitas')
            ->assertSee('Login Admin')
            ->assertSee('Mahasiswa')
            ->assertSee('Dosen');
    }

    public function test_area_admin_tetap_dilindungi_login(): void
    {
        $this->get('/admin/laporan')->assertRedirect('/login');
        $this->get('/admin/pengaduan')->assertRedirect('/login');
        $this->get('/admin/lokasi')->assertRedirect('/login');
    }

    public function test_submit_publik_validasi_field_wajib(): void
    {
        $this->post('/lapor', [])->assertSessionHasErrors(['nama', 'email', 'peran', 'lokasi', 'id_kategori', 'judul', 'deskripsi']);
    }

    public function test_pelapor_dapat_cek_status_dengan_tiket_dan_email_yang_cocok(): void
    {
        $u = Pengguna::factory()->mahasiswa()->create(['email' => 'cek@kampus.test']);
        $p = Pengaduan::factory()->create(['id_pengguna' => $u->id_pengguna, 'judul' => 'AC rusak']);

        $this->post('/cek-pengaduan', ['nomor_tiket' => $p->nomor_tiket, 'email' => 'cek@kampus.test'])
            ->assertOk()
            ->assertSee($p->nomor_tiket)
            ->assertSee('AC rusak');
    }

    public function test_cek_status_ditolak_jika_email_tidak_cocok(): void
    {
        $u = Pengguna::factory()->mahasiswa()->create(['email' => 'asli@kampus.test']);
        $p = Pengaduan::factory()->create(['id_pengguna' => $u->id_pengguna]);

        $this->post('/cek-pengaduan', ['nomor_tiket' => $p->nomor_tiket, 'email' => 'salah@kampus.test'])
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }
}
