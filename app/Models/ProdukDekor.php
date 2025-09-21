<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukDekor extends Model
{
    use HasFactory;

    protected $table = 'produkdekor'; // Nama tabel
    protected $fillable = ['gambar', 'judul_produk', 'deskripsi']; // Kolom yang bisa diisi (mass assignable)
}
