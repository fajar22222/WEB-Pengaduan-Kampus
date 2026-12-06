# Public Pelapor Pengaduan (Tanpa Login) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Pelapor (Mahasiswa/Dosen) dapat membuat dan mengecek pengaduan tanpa login; hanya Admin dan Petugas yang tetap login.

**Architecture:** Tambah alur publik berbasis controller/request/view baru untuk submit pengaduan dan cek status (nomor tiket + email). Pengaduan tetap terkait ke record `Pengguna` pelapor yang dicari/dibuat otomatis dari email (password random tidak dipakai login). Route/halaman pelapor lama yang butuh sesi disembunyikan; alur admin/petugas tetap.

**Tech Stack:** Laravel 12, Blade, PHP 8.3, PHPUnit, MySQL (produksi) / SQLite memory (test).

**Spec:** Persetujuan chat 2026-12-06 — opsi 3, pelapor Mahasiswa+Dosen tanpa login, petugas+admin tetap login, identitas manual, cek status nomor tiket + email, selebihnya disesuaikan.

## Global Constraints

- Jangan jalankan perintah destruktif DB; jangan hapus/timpa DB `pengaduan_kampus`.
- Perubahan skema harus aditif/aman untuk data existing.
- Status enum tetap kapital (`Menunggu`, `Diverifikasi`, `Diproses`, `Selesai`, `Ditolak`).
- Pelapor publik hanya peran `mahasiswa` atau `dosen`; admin/petugas tetap login.
- Pencatatan audit (`riwayat_pengaduan`) tetap berjalan.
- Tidak mengubah data existing; akun demo/password tetap.

## Review Focus

- Submit publik tanpa login membuat pengaduan valid dengan `id_pengguna` terisi dan status `Menunggu` + audit awal tercatat.
- Email yang sama tidak membuat duplikat pengguna yang bentrok; pengaduan kedua tetap tersimpan.
- Cek status menolak kombinasi nomor tiket + email yang tidak cocok (tidak bocor data).
- Route pengaduan lama yang butuh auth pelapor tidak menyebabkan 500/bocor; admin/petugas tetap bisa login dan pakai fitur masing-masing.
- Petugas yang login tidak bisa dipaksa ke alur publik yang salah; pelapor tidak mendapat sesi login.

---

### Task 1: Service + request untuk submit publik

**Files:**
- Modify: `app/Services/PengaduanService.php`
- Create: `app/Http/Requests/StorePengaduanPublikRequest.php`
- Test: `tests/Feature/PengaduanPublikTest.php`

**Interfaces:**
- Produces: `PengaduanService::buatDariPublik(array $data): Pengaduan` (membuat/mencocokkan Pengguna pelapor by email, resolve/make lokasi, buat pengaduan + audit).
- Produces: `StorePengaduanPublikRequest` rules: `nama` required string max 100, `email` required email max 100, `nomor_induk` nullable string max 30, `peran` required in:mahasiswa,dosen, `lokasi` required string max 255, `id_kategori` required exists:kategori_kerusakan,id_kategori, `judul` required max 150, `deskripsi` required max 5000.

- [ ] **Step 1: Write the failing test**

```php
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
    $this->assertDatabaseHas('riwayat_pengaduan', ['id_pengaduan' => $p->id_pengaduan, 'status_baru' => 'Menunggu']);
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
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=PengaduanPublikTest`
Expected: FAIL (route/method missing).

- [ ] **Step 3: Implement minimal service/request code**

- Add `StorePengaduanPublikRequest` with rules/attributes above.
- Add `PengaduanService::buatDariPublik(array $data): Pengaduan` that: normalizes email, finds `Pengguna` by email; if none creates pelapor with random hashed password and peran from data (only mahasiswa/dosen); if existing keeps existing role; resolves/creates `Lokasi` by label text (extract reusable helper `resolveLokasi(string $teks): int`); creates pengaduan + audit in transaction.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=PengaduanPublikTest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Services/PengaduanService.php app/Http/Requests/StorePengaduanPublikRequest.php tests/Feature/PengaduanPublikTest.php
git commit -m "feat: add public pengaduan submission service"
```

### Task 2: Controller, route, dan view publik (buat + sukses)

**Files:**
- Create: `app/Http/Controllers/PublicPengaduanController.php`
- Modify: `routes/web.php`
- Create: `resources/views/pengaduan/publik-create.blade.php`
- Create: `resources/views/pengaduan/publik-sukses.blade.php`
- Modify: `app/Http/Controllers/PengaduanController.php` (keep for admin/petugas detail/index as needed)
- Test: `tests/Feature/PengaduanPublikTest.php`

**Interfaces:**
- Produces: `GET /lapor` (`lapor.create`), `POST /lapor` (`lapor.store`), `GET /lapor/sukses/{nomorTiket}` (`lapor.sukses`).

- [ ] **Step 1: Add failing/covering tests for routes and validation**

```php
public function test_halaman_lapor_publik_dapat_diakses_tanpa_login(): void
{
    $this->get('/lapor')->assertOk()->assertSee('Lapor Kerusakan');
}

public function test_submit_publik_validasi_field_wajib(): void
{
    $this->post('/lapor', [])->assertSessionHasErrors(['nama','email','peran','lokasi','id_kategori','judul','deskripsi']);
}
```

- [ ] **Step 2: Run tests to verify red/green status as expected**

Run: `php artisan test --filter=PengaduanPublikTest`

- [ ] **Step 3: Implement controller/routes/views**

- `PublicPengaduanController`: `create()` returns `pengaduan.publik-create` with kategori/lokasi; `store()` calls service and redirects to `lapor.sukses`; `sukses(string $nomorTiket)` finds pengaduan by ticket number or 404.
- `routes/web.php`: add public `/lapor*`; redirect old `/pengaduan/create` to `/lapor` for convenience; keep admin/petugas detail routes behind auth.
- Views use `layouts.app-public`, clear form, `#1E45FB` button style.

- [ ] **Step 4: Run tests**

Run: `php artisan test --filter=PengaduanPublikTest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/PublicPengaduanController.php routes/web.php resources/views/pengaduan/publik-create.blade.php resources/views/pengaduan/publik-sukses.blade.php
git commit -m "feat: add public pelapor report form"
```

### Task 3: Cek status publik (nomor tiket + email)

**Files:**
- Modify: `app/Http/Controllers/PublicPengaduanController.php`
- Modify: `routes/web.php`
- Create: `resources/views/pengaduan/cek-status.blade.php`
- Test: `tests/Feature/PengaduanPublikTest.php`

- [ ] **Step 1: Write failing tests**

```php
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
```

- [ ] **Step 2: Run test to verify fail**

Run: `php artisan test --filter=PengaduanPublikTest`

- [ ] **Step 3: Implement cek status**

- `GET /cek-pengaduan` (`lapor.cek`) shows form.
- `POST /cek-pengaduan` (`lapor.cek.submit`) validates `nomor_tiket` required, `email` required email; finds pengaduan by nomor tiket where pelapor email matches (case-insensitive); returns same view with `$hasil` or generic not-found message.

- [ ] **Step 4: Run tests**

Run: `php artisan test --filter=PengaduanPublikTest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/PublicPengaduanController.php routes/web.php resources/views/pengaduan/cek-status.blade.php tests/Feature/PengaduanPublikTest.php
git commit -m "feat: add public complaint status check"
```

### Task 4: Auth/UI cleanup untuk "hanya admin + petugas login"

**Files:**
- Modify: `app/Http/Controllers/AuthController.php`
- Modify: `routes/web.php`
- Modify: `resources/views/auth/login.blade.php`
- Modify: `resources/views/layouts/app-public.blade.php`
- Modify: `resources/views/dashboard.blade.php`
- Modify: `tests/Feature/RegistrasiTest.php`
- Modify: `tests/Feature/UiPolishTest.php` (if needed)

- [ ] **Step 1: Write/update failing tests**

- Pelapor (mahasiswa/dosen) cannot login (error). 
- `/register` not available (or removed) and login page has no register link; has link to lapor/cek status.
- Admin/petugas still can login.

- [ ] **Step 2: Run tests to verify red**

Run: `php artisan test --filter=RegistrasiTest --filter=UiPolishTest`

- [ ] **Step 3: Implement**

- `AuthController@login`: after attempt, if role mahasiswa/dosen logout and return error "Login hanya untuk admin dan petugas."; allow admin/petugas.
- Remove `/register` routes and register links. (Keep register view/controller code only if harmless; prefer remove route exposure.)
- Login view: CTA "Lapor Kerusakan" + "Cek Status Pengaduan"; no register.
- App-public header: links to Lapor/Cek Status/Login Admin & Petugas.
- Dashboard CTA for pelapor role points to `/lapor` (or hidden, since pelapor no session); keep safe.

- [ ] **Step 4: Run tests**

Run: `php artisan test --filter=RegistrasiTest --filter=UiPolishTest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/AuthController.php routes/web.php resources/views/auth/login.blade.php resources/views/layouts/app-public.blade.php resources/views/dashboard.blade.php tests/Feature/RegistrasiTest.php tests/Feature/UiPolishTest.php
git commit -m "feat: restrict login to admin and petugas"
```

### Task 5: Full verification

- [ ] **Step 1: Run targeted suites**

Run: `php artisan test --filter=PengaduanPublikTest --filter=PengaduanCreateTest --filter=RegistrasiTest --filter=UiPolishTest`
Expected: PASS

- [ ] **Step 2: Run full suite**

Run: `php artisan test`
Expected: PASS

- [ ] **Step 3: Sanity check routes**

Run: `php artisan route:list --except-vendor --path=lapor`
Expected: lapor.create/store/sukses/cek routes present.

- [ ] **Step 4: Commit any final test fix**

```bash
git add -A
git commit -m "test: align suite with public pelapor flow"
```
