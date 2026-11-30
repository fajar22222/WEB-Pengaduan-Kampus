<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->increments('id_pengaduan');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_kategori');
            $table->unsignedInteger('id_lokasi');
            $table->unsignedInteger('id_petugas')->nullable();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->enum('status', ['Menunggu', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'])
                ->default('Menunggu');
            $table->text('catatan_admin')->nullable();
            $table->dateTime('tanggal_dibuat')->useCurrent();
            $table->dateTime('tanggal_diperbarui')->useCurrent();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnDelete();
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_kerusakan')->restrictOnDelete();
            $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->restrictOnDelete();
            $table->foreign('id_petugas')->references('id_pengguna')->on('pengguna')->restrictOnDelete();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
