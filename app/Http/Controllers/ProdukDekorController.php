<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukDekor;
use Illuminate\Support\Facades\Storage;

class ProdukDekorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Proteksi semua method controller dengan middleware auth
    }
    // Menampilkan halaman produk dekor dengan daftar produk
    public function index()
    {
        $produkdekors = ProdukDekor::all();  // Mengambil semua data dari tabel produkdekor
        return view('dashboard_admin.tambahdekor', compact('produkdekors'));  // Kirim data produk ke view
    }

    // Menyimpan produk dekor baru
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        // Upload gambar ke folder uploads/produkdekor
        $path = $request->file('gambar')->store('uploads/produkdekor', 'public');

        ProdukDekor::create([
            'gambar' => $path,
            'judul_produk' => $request->judul_produk,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('tambahdekor')->with('success', 'Produk dekor berhasil ditambahkan!');
    }

    // Menyimpan pembaruan produk dekor
    public function update(Request $request, $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $produkdekor = ProdukDekor::findOrFail($id);

        // Handle gambar jika ada yang diunggah
        if ($request->hasFile('gambar')) {
            if ($produkdekor->gambar && Storage::disk('public')->exists($produkdekor->gambar)) {
                Storage::disk('public')->delete($produkdekor->gambar);  // Hapus gambar lama
            }
            $path = $request->file('gambar')->store('uploads/produkdekor', 'public');
            $produkdekor->gambar = $path;
        }

        // Update data produk dekor
        $produkdekor->judul_produk = $request->judul_produk;
        $produkdekor->deskripsi = $request->deskripsi;
        $produkdekor->save();

        return redirect()->route('tambahdekor')->with('success', 'Produk dekor berhasil diperbarui!');
    }

    // Menghapus produk dekor
    public function destroy($id)
    {
        $produkdekor = ProdukDekor::findOrFail($id);

        if ($produkdekor->gambar && Storage::disk('public')->exists($produkdekor->gambar)) {
            Storage::disk('public')->delete($produkdekor->gambar);  // Hapus gambar dari storage
        }

        $produkdekor->delete();

        return redirect()->route('tambahdekor')->with('success', 'Produk dekor berhasil dihapus!');
    }
}
