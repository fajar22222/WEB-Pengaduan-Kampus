<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pengaduan', function (Blueprint $table) {
            $table->bigIncrements('id_riwayat');
            $table->unsignedBigInteger('id_pengaduan');
            $table->unsignedBigInteger('id_pengguna');
            $table->string('status_sebelumnya', 20)->nullable();
            $table->string('status_baru', 20);
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_perubahan');

            $table->foreign('id_pengaduan')->references('id_pengaduan')->on('pengaduan')->cascadeOnDelete();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnDelete();

            $table->index('tanggal_perubahan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pengaduan');
    }
};
