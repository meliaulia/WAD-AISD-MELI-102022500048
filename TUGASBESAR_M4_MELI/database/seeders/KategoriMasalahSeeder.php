<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use Illuminate\Database\Seeder;

class KategoriMasalahSeeder extends Seeder
{
    /**
     * Mengisi data awal kategori masalah IT.
     */
    public function run(): void
    {
        // Kalau tabel sudah ada isinya, berhenti supaya data tidak dobel
        if (KategoriMasalah::query()->exists()) {
            return;
        }

        $kategori = [
            [
                'nama_kategori' => 'Hardware',
                'deskripsi' => 'Masalah perangkat keras seperti PC, printer, atau monitor.',
                'prioritas' => 'High',
            ],
            [
                'nama_kategori' => 'Software',
                'deskripsi' => 'Masalah aplikasi, instalasi, atau sistem operasi.',
                'prioritas' => 'Medium',
            ],
            [
                'nama_kategori' => 'Network',
                'deskripsi' => 'Masalah jaringan, WiFi, atau koneksi internet.',
                'prioritas' => 'High',
            ],
        ];

        foreach ($kategori as $item) {
            KategoriMasalah::create($item);
        }
    }
}