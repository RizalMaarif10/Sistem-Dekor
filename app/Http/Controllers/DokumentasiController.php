<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;

class DokumentasiController extends Controller
{
    public function index()
    {
        // Mengambil data dari database sesuai kategori
        $rias = Galeri::where('kategori', 'Rias Pengantin')->get();
        $dekorasi = Galeri::where('kategori', 'Dekorasi')->get();

        // Mengirim data ke view 'dokumentasi'
        return view('dokumentasi', compact('rias', 'dekorasi'));
    }
}
