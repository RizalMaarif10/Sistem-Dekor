<?php

namespace App\Http\Controllers;

use App\Models\HubungiKami;      // Model untuk tabel pesan Hubungi Kami
use App\Models\ProdukRias;       // Model untuk tabel produk rias
use App\Models\ProdukDekor;      // Model untuk tabel produk dekorasi
use App\Models\Galeri;    
class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Proteksi semua method controller dengan middleware auth
    }
    /**
     * Tampilkan halaman Dashboard Admin dengan statistik.
     */
    public function index()
    {
        // Mengambil jumlah pesan, produk rias, dan produk dekorasi
        $totalPesan = HubungiKami::count();             // Hitung total pesan Hubungi Kami
        $totalProdukRias = ProdukRias::count();         // Hitung total produk rias
        $totalProdukDekorasi = ProdukDekor::count();    // Hitung total produk dekorasi
        $totalGaleri = Galeri::count();
        // Mengirim data ke view dashboard
        return view('dashboard_admin.dashboard', compact('totalPesan', 'totalProdukRias', 'totalProdukDekorasi', 'totalGaleri'));
    }
}
