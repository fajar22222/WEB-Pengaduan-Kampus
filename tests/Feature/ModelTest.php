<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_peran_dan_status_di_cast_ke_enum(): void
    {
        $u = Pengguna::factory()->create(['peran' => 'admin']);
        $p = Pengaduan::factory()->create(['status' => 'menunggu']);

        $this->assertSame(Peran::Admin, $u->peran);
        $this->assertSame(StatusPengaduan::Menunggu, $p->status);
    }

    public function test_relasi_dan_nomor_tiket(): void
    {
        $p = Pengaduan::factory()->create(['tanggal_dibuat' => '2026-11-30 10:00:00']);

        $this->assertSame($p->id_pengguna, $p->pelapor->id_pengguna);
        $this->assertSame(
            'PGD-2026-'.str_pad((string) $p->id_pengaduan, 4, '0', STR_PAD_LEFT),
            $p->nomor_tiket
        );
    }
}
