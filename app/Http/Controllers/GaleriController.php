<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Proteksi semua method controller dengan middleware auth
    }
    // Menampilkan halaman galeri dengan daftar galeri
    public function index()
    {
        $galeris = Galeri::all();
        return view('dashboard_admin.tambahgaleri', compact('galeris'));
    }

    // Menyimpan galeri baru
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:100',
        ]);

        $path = $request->file('gambar')->store('uploads/galeri', 'public');

        Galeri::create([
            'gambar' => $path,
            'judul' => $request->judul,
            'kategori' => $request->kategori,
        ]);

        return redirect()->route('tambahgaleri')->with('success', 'Galeri berhasil ditambahkan!');
    }

    // Menyimpan pembaruan galeri
    public function update(Request $request, $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
        ]);

        $galeri = Galeri::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
                Storage::disk('public')->delete($galeri->gambar); // Hapus gambar lama
            }
            $path = $request->file('gambar')->store('uploads/galeri', 'public');
            $galeri->gambar = $path;
        }

        $galeri->judul = $request->judul;
        $galeri->kategori = $request->kategori;
        $galeri->save();

        return redirect()->route('tambahgaleri')->with('success', 'Galeri berhasil diperbarui!');
    }

    // Menghapus galeri
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
            Storage::disk('public')->delete($galeri->gambar); // Hapus gambar dari storage
        }

        $galeri->delete();

        return redirect()->route('tambahgaleri')->with('success', 'Galeri berhasil dihapus!');
    }
}
