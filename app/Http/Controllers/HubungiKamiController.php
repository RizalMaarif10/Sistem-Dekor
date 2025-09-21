<?php

namespace App\Http\Controllers;

use App\Models\HubungiKami; // Menggunakan model HubungiKami
use Illuminate\Http\Request;

class HubungiKamiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Proteksi semua method controller dengan middleware auth
    }
    /**
     * Menampilkan daftar pesan dari tabel 'hubungikami'.
     */
    public function index()
    {
        // Mengambil semua pesan dari database
        $pesanHubungi = HubungiKami::latest()->get(); // Urutkan pesan berdasarkan tanggal terbaru

        // Mengirim data pesan ke view 'admin.hubungikami.index'
        return view('dashboard_admin.hubungikami', compact('pesanHubungi'));
    }

    /**
     * Menghapus pesan dari tabel 'hubungikami'.
     */
    public function destroy($id)
    {
        $hubungiKami = HubungiKami::findOrFail($id);
        $hubungiKami->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
