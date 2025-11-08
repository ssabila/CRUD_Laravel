<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataDiseminasi extends Model
{
    use HasFactory;

    // Tentukan kolom mana yang boleh diisi secara massal
    protected $fillable = [
        'judul', 
        'kategori', 
        'deskripsi', 
        'nilai'
    ];
}
