<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('nomor_induk')->nullable()->unique();
            $table->enum('peran', ['mahasiswa', 'petugas', 'dosen', 'admin'])->default('mahasiswa');
            $table->dateTime('tanggal_dibuat')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
