<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriMasalah extends Model
{
    protected $table = 'kategori_masalah';
    protected $fillable = ['nama_kategori', 'deskripsi', 'prioritas'];
    
    //untuk mematikan fitur timestamps Laravel
    public $timestamps = false; 
}