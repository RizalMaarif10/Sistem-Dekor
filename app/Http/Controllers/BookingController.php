<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ProdukDekor;
use App\Models\ProdukRias;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('produkdekor', 'produkrias')->latest()->get();
        $produkdekors = ProdukDekor::all();
        $produkrias = ProdukRias::all();

        return view('dashboard_admin.booking', compact('produkdekors', 'produkrias', 'bookings'));
    }

    public function store(Request $request)
    {
        // Validasi awal
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_acara' => 'required|date',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
            'paket_dekorasi_id' => 'nullable|exists:produkdekor,id',
            'paket_rias_id' => 'nullable|exists:produkrias,id',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'tanggal_acara.required' => 'Tanggal acara wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'paket_dekorasi_id.exists' => 'Paket dekorasi tidak valid.',
            'paket_rias_id.exists' => 'Paket rias tidak valid.',
        ]);

        // Validasi tambahan: minimal salah satu dipilih
        if (empty($request->paket_dekorasi_id) && empty($request->paket_rias_id)) {
            session()->flash('from_modal', 'tambah');
            return back()->withInput()->withErrors([
                'paket_dekorasi_id' => 'Pilih minimal satu paket dekorasi atau rias.',
            ]);
        }

        Booking::create([
            'nama' => $request->nama,
            'tanggal_acara' => $request->tanggal_acara,
            'alamat' => $request->alamat,
            'catatan' => $request->catatan,
            'produkdekor_id' => $request->paket_dekorasi_id,
            'produkrias_id' => $request->paket_rias_id,
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_acara' => 'required|date',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
            'paket_dekorasi_id' => 'nullable|exists:produkdekors,id',
            'paket_rias_id' => 'nullable|exists:produkrias,id',
        ]);

        if (empty($request->paket_dekorasi_id) && empty($request->paket_rias_id)) {
            session()->flash('from_modal', 'edit');
            return back()
                ->withInput()
                ->withErrors([
                    'paket_dekorasi_id' => 'Pilih minimal salah satu: Paket Dekorasi atau Paket Rias.',
                ]);
        }

        $booking = Booking::findOrFail($id);
        $booking->update([
            'nama' => $request->nama,
            'tanggal_acara' => $request->tanggal_acara,
            'alamat' => $request->alamat,
            'catatan' => $request->catatan,
            'produkdekor_id' => $request->paket_dekorasi_id,
            'produkrias_id' => $request->paket_rias_id,
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dihapus.');
    }
}
