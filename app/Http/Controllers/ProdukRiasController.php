<?php

namespace App\Http\Controllers;

use App\Models\ProdukRias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukRiasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Proteksi semua method controller dengan middleware auth
    }
    public function index()
    {
        $produkrias = ProdukRias::all();
        return view('dashboard_admin.tambahrias', compact('produkrias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('gambar') ? $request->file('gambar')->store('uploads', 'public') : null;

        ProdukRias::create([
            'judul_produk' => $request->judul_produk,
            'deskripsi' => $request->deskripsi,
            'gambar' => $path,
        ]);

        return redirect()->route('produkrias.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $produk = ProdukRias::findOrFail($id);
        $request->validate([
            'judul_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $produk->gambar = $request->file('gambar')->store('uploads', 'public');
        }

        $produk->update($request->only('judul_produk', 'deskripsi'));

        return redirect()->route('produkrias.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        $produk = ProdukRias::findOrFail($id);
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();
        return redirect()->route('produkrias.index')->with('success', 'Produk berhasil dihapus');
    }
}

