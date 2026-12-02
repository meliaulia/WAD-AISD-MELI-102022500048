<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel kategori_masalah.
     */
    public function up(): void
    {
        Schema::create('kategori_masalah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100)->unique();
            $table->string('deskripsi', 255);
            $table->enum('prioritas', ['6 Jam', '24 Jam', '48 Jam']);
        });
    }

    /**
     * Menghapus tabel kategori_masalah (kebalikan dari up).
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_masalah');
    }
};