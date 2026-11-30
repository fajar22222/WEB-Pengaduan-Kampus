<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->bigIncrements('id_lokasi');
            $table->string('nama_gedung', 100);
            $table->string('lantai_gedung', 20);
            $table->string('nama_ruangan', 100);
            $table->text('deskripsi')->nullable();
            $table->dateTime('tanggal_dibuat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
