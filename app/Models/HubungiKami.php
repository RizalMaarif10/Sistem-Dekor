<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HubungiKami extends Model
{
    use HasFactory;

    // Tentukan tabel yang digunakan oleh model ini
    protected $table = 'hubungikami';

    // Kolom-kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama',
        'email',
        'pesan',
    ];
}
