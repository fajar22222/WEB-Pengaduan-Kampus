<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PengaduanAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PublicPengaduanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPengaduanController::class, 'create'])->name('beranda');

Route::get('/lapor', [PublicPengaduanController::class, 'create'])->name('lapor.create');
Route::post('/lapor', [PublicPengaduanController::class, 'store'])->name('lapor.store');
Route::get('/lapor/sukses/{nomorTiket}', [PublicPengaduanController::class, 'sukses'])->name('lapor.sukses');
Route::get('/cek-pengaduan', [PublicPengaduanController::class, 'cekForm'])->name('lapor.cek');
Route::post('/cek-pengaduan', [PublicPengaduanController::class, 'cekSubmit'])->name('lapor.cek.submit');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:mahasiswa,dosen')->group(function () {
        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    });

    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');

    Route::middleware('role:petugas')->prefix('tugas')->name('tugas.')->group(function () {
        Route::get('/', [TugasController::class, 'index'])->name('index');
        Route::get('/{pengaduan}', [TugasController::class, 'show'])->name('show');
        Route::post('/{pengaduan}/selesai', [TugasController::class, 'selesai'])->name('selesai');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn () => 'admin')->name('home');

        Route::get('/pengaduan', [PengaduanAdminController::class, 'index'])->name('pengaduan.index');
        Route::post('/pengaduan/{pengaduan}/verifikasi', [PengaduanAdminController::class, 'verifikasi'])
            ->name('pengaduan.verifikasi');
        Route::post('/pengaduan/{pengaduan}/tolak', [PengaduanAdminController::class, 'tolak'])
            ->name('pengaduan.tolak');
        Route::post('/pengaduan/{pengaduan}/disposisi', [PengaduanAdminController::class, 'disposisi'])
            ->name('pengaduan.disposisi');
        Route::patch('/pengaduan/{pengaduan}/status', [PengaduanAdminController::class, 'updateStatus'])
            ->name('pengaduan.status');

        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');

        Route::resource('lokasi', LokasiController::class)->except('show');
        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('pengguna', PenggunaController::class)->except('show');
    });
});
