<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->bigIncrements('id_pengaduan');
            $table->unsignedBigInteger('id_pengguna');
            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('id_lokasi');
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('status', 20)->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->dateTime('tanggal_dibuat')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnDelete();
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_kerusakan')->restrictOnDelete();
            $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->restrictOnDelete();
            $table->foreign('id_petugas')->references('id_pengguna')->on('pengguna')->restrictOnDelete();

            $table->index('status');
            $table->index('tanggal_dibuat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
