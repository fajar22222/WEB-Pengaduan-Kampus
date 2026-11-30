# Sistem Pengaduan & Monitoring Fasilitas Kampus

Aplikasi web Laravel 12 untuk mengelola pengaduan kerusakan fasilitas kampus. Seluruh 15
use case pada PRD diimplementasikan: login, otorisasi peran, manajemen akun, pembuatan dan
pemantauan aduan, verifikasi/disposisi, tugas petugas, audit log otomatis, dasbor statistik,
serta ekspor laporan PDF dan Excel.

## 1. Persyaratan

- PHP 8.5 (Laragon)
- MySQL 8.0 (Laragon) — server harus berjalan
- Composer 2.x
- Tidak diperlukan Node/npm; aset CSS dan JS disimpan lokal di `public/`

## 2. Menyiapkan database

Database yang dipakai adalah **`pengaduan_kampus`** (5 tabel: `pengguna`, `lokasi`,
`kategori_kerusakan`, `pengaduan`, `riwayat_pengaduan`). File `db_pengaduan.txt` di folder
induk adalah konfigurasi koneksi HeidiSQL, bukan file skema.

1. Jalankan Laragon → **Start All** (atau pastikan `mysqld` aktif di port 3306).
2. Pastikan `.env` berisi:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_kampus
DB_USERNAME=root
DB_PASSWORD=
```

Kata sandi akun di database sudah diubah dari plaintext menjadi hash bcrypt dengan nilai
yang sama, sehingga login tetap memakai `dummy123`.

## 3. Menjalankan aplikasi

```powershell
cd "D:\TUGAS PROJECT BASIS DATA\web-pengaduan"
composer install
php artisan key:generate
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu masuk dengan salah satu akun di bawah.

### Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin Sarpras | `admin@gmail.com` | `dummy123` |
| Petugas | `rizal@gmail.com` | `dummy123` |
| Petugas | `dewi@gmail.com` | `dummy123` |
| Mahasiswa | `andi@gmail.com` | `dummy123` |
| Mahasiswa | `budi@gmail.com` | `dummy123` |
| Dosen | `citra@gmail.com` | `dummy123` |

> Jika database kosong atau Anda ingin data contoh lengkap (6 akun, 5 lokasi, 4 kategori,
> 12 aduan), jalankan `php artisan migrate:fresh --seed`. **Perintah ini menghapus seluruh
> data yang ada**, jangan dijalankan pada database yang ingin dipertahankan. Seeder tidak
> menimpa database yang sudah berisi akun.

## 4. Alur status

```
Menunggu ──verifikasi──▶ Diverifikasi ──disposisi──▶ Diproses ──selesai──▶ Selesai
    │
    └──tolak──▶ Ditolak
```

Setiap perubahan status memicu satu entri `riwayat_pengaduan` secara otomatis (audit log).
`Ditolak` dan `Selesai` bersifat final. Alasan penolakan disimpan di `catatan_admin` dan
disalin ke catatan riwayat sehingga tampil di linimasa dan halaman detail.

## 5. Halaman per peran

| Peran | Halaman utama |
|---|---|
| Pengunjung | `/login` |
| Mahasiswa / Dosen | `/dashboard`, `/pengaduan`, `/pengaduan/create`, `/pengaduan/{id}` |
| Admin Sarpras | `/dashboard`, `/admin/pengaduan`, `/admin/lokasi`, `/admin/kategori`, `/admin/pengguna`, `/admin/audit`, `/admin/laporan` |
| Petugas | `/dashboard`, `/tugas`, `/pengaduan/{id}` |

Tombol aksi muncul sesuai peran dan status: Admin melihat **Verifikasi**, **Tolak**, lalu
**Pilih Petugas**; Petugas melihat **Tandai Selesai** pada tugas yang ditugaskan kepadanya.

## 6. Pengujian

```powershell
php artisan test
```

Tes memakai SQLite `:memory:` (Lihat `phpunit.xml`) sehingga tidak mengubah MySQL.
Cakupan tes mencakup login, pembatasan peran, validasi, kepemilikan aduan, transisi status,
audit log, penghapusan akun dengan riwayat, seeder, dan ekspor PDF/Excel.

## 7. Catatan implementasi

- Tepat 5 tabel domain sesuai PRD; tidak ada tabel tambahan.
- Status disimpan memakai nilai yang sama dengan skema database: `Menunggu`, `Diverifikasi`,
  `Diproses`, `Selesai`, `Ditolak`; peran: `mahasiswa`, `dosen`, `admin`, `petugas`.
- Nomor tiket berbentuk `PGD-YYYY-0001` dan dihitung dari `id_pengaduan`.
- Otorisasi halaman memakai middleware `role`; kepemilikan aduan memakai `PengaduanPolicy`.
- Ekspor memakai `barryvdh/laravel-dompdf` (PDF) dan `phpoffice/phpspreadsheet` (XLSX).
- Zona waktu `Asia/Jakarta`, locale `id`.
- Di luar lingkup: unggah foto, notifikasi push, dan integrasi inventaris.
