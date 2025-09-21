<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukDekor; // Import model Decoration

class DekorasiController extends Controller
{
    public function index()
    {
        // Mengambil semua data dekorasi dari database
        $produkdekors = ProdukDekor::all();

        // Mengirimkan data ke view 'decorations.index'
        return view('produk.dekorasi', compact('produkdekors'));
    }
}
