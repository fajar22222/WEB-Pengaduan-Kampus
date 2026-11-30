<?php

namespace Database\Seeders;

use App\Enums\StatusPengaduan;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Services\PengaduanService;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Pengguna::exists()) {
            return;
        }

        $password = 'dummy123';

        $admin = Pengguna::create([
            'nama' => 'Admin Kampus',
            'email' => 'admin@gmail.com',
            'password' => $password,
            'nomor_induk' => null,
            'peran' => 'admin',
        ]);

        $petugas1 = Pengguna::create([
            'nama' => 'Rizal Pratama', 'email' => 'rizal@gmail.com', 'password' => $password,
            'nomor_induk' => null, 'peran' => 'petugas',
        ]);

        $petugas2 = Pengguna::create([
            'nama' => 'Dewi Anggraini', 'email' => 'dewi@gmail.com', 'password' => $password,
            'nomor_induk' => null, 'peran' => 'petugas',
        ]);

        $mahasiswa1 = Pengguna::create([
            'nama' => 'Andi Saputra', 'email' => 'andi@gmail.com', 'password' => $password,
            'nomor_induk' => '20260001', 'peran' => 'mahasiswa',
        ]);

        $mahasiswa2 = Pengguna::create([
            'nama' => 'Budi Santoso', 'email' => 'budi@gmail.com', 'password' => $password,
            'nomor_induk' => '20260002', 'peran' => 'mahasiswa',
        ]);

        $dosen = Pengguna::create([
            'nama' => 'Citra Lestari', 'email' => 'citra@gmail.com', 'password' => $password,
            'nomor_induk' => '19870001', 'peran' => 'dosen',
        ]);

        $lokasi = collect([
            ['nama_gedung' => 'Gedung A', 'lantai_gedung' => '1', 'nama_ruangan' => 'A101', 'deskripsi' => 'Ruang kelas'],
            ['nama_gedung' => 'Gedung A', 'lantai_gedung' => '2', 'nama_ruangan' => 'A201', 'deskripsi' => 'Laboratorium komputer'],
            ['nama_gedung' => 'Gedung B', 'lantai_gedung' => '1', 'nama_ruangan' => 'B102', 'deskripsi' => 'Ruang baca'],
            ['nama_gedung' => 'Gedung B', 'lantai_gedung' => '2', 'nama_ruangan' => 'B203', 'deskripsi' => 'Ruang dosen'],
            ['nama_gedung' => 'Gedung C', 'lantai_gedung' => '1', 'nama_ruangan' => 'C104', 'deskripsi' => 'Toilet umum'],
        ])->map(fn (array $data) => Lokasi::create($data));

        $kategori = collect(['Listrik', 'AC', 'Furnitur', 'Sanitasi'])
            ->map(fn (string $nama) => KategoriKerusakan::create([
                'nama_kategori' => $nama,
                'deskripsi' => "Kerusakan kategori {$nama}",
            ]));

        $data = [
            ['Komputer laboratorium tidak menyala', 'Diproses'],
            ['Kursi ruang kelas rusak', 'Menunggu'],
            ['Plafon ruang kelas bocor', 'Selesai'],
            ['Keran toilet rusak', 'Diproses'],
            ['Lampu ruang baca mati', 'Menunggu'],
            ['AC ruang dosen tidak dingin', 'Diverifikasi'],
            ['Meja belajar patah', 'Selesai'],
            ['Stopkontak ruang A101 short', 'Ditolak'],
            ['Kipas angin ruang kelas berisik', 'Menunggu'],
            ['Pintu toilet macet', 'Diproses'],
            ['Jendela ruang B203 retak', 'Selesai'],
            ['Lampu koridor Gedung C berkedip', 'Menunggu'],
        ];

        /** @var PengaduanService $service */
        $service = app(PengaduanService::class);

        foreach ($data as $i => [$judul, $status]) {
            $pelapor = match ($i % 3) {
                0 => $dosen,
                1 => $mahasiswa1,
                default => $mahasiswa2,
            };

            $pengaduan = $service->buat($pelapor, [
                'id_lokasi' => $lokasi[$i % $lokasi->count()]->id_lokasi,
                'id_kategori' => $kategori[$i % $kategori->count()]->id_kategori,
                'judul' => $judul,
                'deskripsi' => "Laporan kerusakan: {$judul}. Mohon ditindaklanjuti.",
            ]);

            $petugas = $i % 2 === 0 ? $petugas1 : $petugas2;

            if ($status === StatusPengaduan::Menunggu->value) {
                continue;
            }

            if ($status === StatusPengaduan::Ditolak->value) {
                $service->tolak($pengaduan, $admin, 'Data tidak lengkap; silakan kirim ulang.');
                continue;
            }

            $service->verifikasi($pengaduan, $admin);

            if ($status === StatusPengaduan::Diverifikasi->value) {
                continue;
            }

            $service->disposisi($pengaduan, $admin, $petugas);

            if ($status === StatusPengaduan::Selesai->value) {
                $service->selesaikan($pengaduan, $petugas, 'Kerusakan sudah ditangani.');
            }
        }
    }
}
