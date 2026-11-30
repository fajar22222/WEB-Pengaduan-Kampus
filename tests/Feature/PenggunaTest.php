<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\RiwayatPengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_membuat_akun_dengan_kata_sandi_ter_hash(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/pengguna', [
            'nama' => 'Siti',
            'email' => 'siti@kampus.test',
            'nomor_induk' => '2026001',
            'peran' => 'mahasiswa',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.pengguna.index'));

        $u = Pengguna::where('email', 'siti@kampus.test')->firstOrFail();

        $this->assertNotSame('rahasia123', $u->password);
        $this->assertTrue(Hash::check('rahasia123', $u->password));
    }

    public function test_akun_dengan_riwayat_tidak_bisa_dihapus(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $pelapor = Pengguna::factory()->create();
        Pengaduan::factory()->create(['id_pengguna' => $pelapor->id_pengguna]);

        $this->actingAs($admin)->delete("/admin/pengguna/{$pelapor->id_pengguna}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $pelapor->id_pengguna]);
    }

    public function test_akun_yang_hanya_menjadi_aktor_riwayat_tidak_bisa_dihapus(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $actor = Pengguna::factory()->petugas()->create();
        $pengaduan = Pengaduan::factory()->create();
        RiwayatPengaduan::factory()->create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_pengguna' => $actor->id_pengguna,
        ]);

        $this->actingAs($admin)->delete("/admin/pengguna/{$actor->id_pengguna}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $actor->id_pengguna]);
    }

    public function test_admin_tidak_bisa_mengubah_perannya_sendiri(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->put("/admin/pengguna/{$admin->id_pengguna}", [
            'nama' => $admin->nama,
            'email' => $admin->email,
            'nomor_induk' => null,
            'peran' => 'mahasiswa',
            'password' => '',
        ])->assertSessionHas('error');

        $this->assertSame(\App\Enums\Peran::Admin, $admin->fresh()->peran);
    }

    public function test_update_tanpa_kata_sandi_tidak_mengubah_kata_sandi(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $u = Pengguna::factory()->create(['password' => 'rahasia123']);
        $lama = $u->password;

        $this->actingAs($admin)->put("/admin/pengguna/{$u->id_pengguna}", [
            'nama' => 'Nama Baru',
            'email' => $u->email,
            'nomor_induk' => null,
            'peran' => 'mahasiswa',
            'password' => '',
        ])->assertRedirect(route('admin.pengguna.index'));

        $u->refresh();

        $this->assertSame('Nama Baru', $u->nama);
        $this->assertSame($lama, $u->password);
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $this->actingAs($admin)->delete("/admin/pengguna/{$admin->id_pengguna}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $admin->id_pengguna]);
    }

    public function test_pelapor_tidak_bisa_membuka_manajemen_akun(): void
    {
        $mhs = Pengguna::factory()->create();

        $this->actingAs($mhs)->get('/admin/pengguna')->assertForbidden();
    }
}
