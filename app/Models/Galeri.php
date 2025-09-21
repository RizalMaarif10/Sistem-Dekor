<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    // Nama tabel (jika tabel bernama default, bisa dihapus)
    protected $table = 'galeris';

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'gambar',
        'judul',
        'kategori',
    ];
}
