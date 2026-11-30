<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->bigIncrements('id_pengguna');
            $table->string('nama', 120);
            $table->string('email', 150)->unique();
            $table->string('password', 255);
            $table->string('nomor_induk', 30)->nullable()->unique();
            $table->string('peran', 20)->default('mahasiswa');
            $table->dateTime('tanggal_dibuat')->nullable();
            $table->index('peran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
