<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HubungiKami; // pastikan model sesuai

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        // Simpan data ke database
        HubungiKami::create([
            'nama' => $request->input('nama'),
            'email' => $request->input('email'),
            'pesan' => $request->input('pesan'),
        ]);

        // Berikan feedback kepada user
        return redirect()->back()->with('success', 'Pesan Anda telah dikirim!');
    }
}
