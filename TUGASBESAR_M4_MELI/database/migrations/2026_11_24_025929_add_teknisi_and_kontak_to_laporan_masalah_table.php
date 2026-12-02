<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporan_masalah', function (Blueprint $table) {
            // Kolom sudah tersedia di database.
            // Tidak perlu menambahkan kolom kembali.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak menghapus kolom karena kolom sudah ada
        // sebelum migration ini dijalankan.
    }
};
