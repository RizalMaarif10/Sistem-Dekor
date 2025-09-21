<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProdukDekor;
use App\Models\ProdukRias;
class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tanggal_acara',
        'alamat',
        'produkdekor_id',
        'produkrias_id',
        'catatan'
    ];

    public function produkdekor()
{
    return $this->belongsTo(ProdukDekor::class, 'produkdekor_id');
}

public function produkrias()
{
    return $this->belongsTo(ProdukRias::class, 'produkrias_id');
}



}