<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukRias;
class RiasController extends Controller
{
    public function index()
{
    $produkrias = ProdukRias::all(); // Mengambil semua data produk rias dari database
    return view('produk.rias', compact('produkrias'));
}

}
