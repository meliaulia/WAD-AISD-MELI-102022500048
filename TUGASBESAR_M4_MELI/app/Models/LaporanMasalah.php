<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanMasalah extends Model
{
    protected $table = 'laporan_masalah';

    protected $fillable = [
        'user_id',
        'kategori_masalah_id',
        'judul',
        'deskripsi',
        'status',
        'teknisi_id',
        'kontak_user',
    ];

    // Relasi ke pengguna yang membuat laporan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke kategori masalah
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMasalah::class, 'kategori_masalah_id');
    }
}
