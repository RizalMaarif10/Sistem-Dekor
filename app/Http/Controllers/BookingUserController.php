<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\ProdukDekor;
use App\Models\ProdukRias;  
class BookingUserController extends Controller
{
     public function index()
    {
        $bookings = Booking::with(['produkdekor', 'produkrias'])->get();

        return view('bookinguser', compact( 'bookings'));
    }
}
