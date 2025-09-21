<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    // Tentukan nama tabel (opsional jika nama tabel adalah 'admins')
    protected $table = 'admins';

    // Tentukan kolom yang bisa diisi (fillable)
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Sembunyikan password dan token dari array
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
