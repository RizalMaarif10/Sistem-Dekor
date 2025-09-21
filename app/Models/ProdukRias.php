<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukRias extends Model
{
    use HasFactory;

    protected $table = 'produkrias'; // Nama tabel yang akan digunakan
    
    protected $fillable = [
        'judul_produk',
        'deskripsi',
        'gambar'
    ]; // Kolom yang bisa diisi secara mass assignment
}
