<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_masalah', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi dengan tabel kategori_masalah
            $table->foreignId('kategori_masalah_id')
                ->constrained('kategori_masalah')
                ->restrictOnDelete();

            // Data laporan
            $table->string('judul', 150);
            $table->text('deskripsi');

            // Status laporan
            $table->enum('status', [
                'Menunggu',
                'Sedang Diproses',
                'Selesai'
            ])->default('Menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_masalah');
    }
};
