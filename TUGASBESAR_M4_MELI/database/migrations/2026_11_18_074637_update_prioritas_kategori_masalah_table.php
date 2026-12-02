<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE kategori_masalah
            MODIFY prioritas ENUM('6 Jam', '24 Jam', '48 Jam') NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE kategori_masalah
            SET prioritas = CASE
                WHEN prioritas = '6 Jam' THEN 'High'
                WHEN prioritas = '24 Jam' THEN 'Medium'
                WHEN prioritas = '48 Jam' THEN 'Low'
                ELSE prioritas
            END
        ");

        DB::statement("
            ALTER TABLE kategori_masalah
            MODIFY prioritas ENUM('High', 'Medium', 'Low') NOT NULL
        ");
    }
};