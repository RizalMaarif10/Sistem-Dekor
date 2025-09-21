<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\ProdukDekorController;
use App\Http\Controllers\RiasController;
use App\Http\Controllers\DekorasiController;
use App\Http\Controllers\ProdukRiasController;
use App\Http\Controllers\HubungiKamiController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
 use App\Http\Controllers\BookingUserController;
 use App\Http\Controllers\BookingController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan route web untuk aplikasi Anda.
| Semua route ini dimuat oleh RouteServiceProvider dan akan diberi
| middleware "web" secara otomatis.
|
*/

// Route untuk halaman dashboard utama
Route::get('/', function () {
    return view('dashboard'); // Mengarahkan ke view dashboard
})->name('home');



Route::get('/home/hubungi', function () {
    return view('hubungi');
})->name('contact.form');
Route::post('/home/hubungi', [ContactController::class, 'store'])->name('contact.store');

// Route untuk halaman produk dekorasi (menggunakan DekorasiController)
Route::get('/home/produk/dekorasi', [DekorasiController::class, 'index'])->name('produk.dekorasi');

// Route untuk halaman produk rias (menggunakan RiasController)
Route::get('/home/produk/rias', [RiasController::class, 'index'])->name('produk.rias');

// Route untuk halaman dokumentasi (menggunakan DokumentasiController)
Route::get('home/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi.index');

Route::get('home/booking', [BookingUserController::class, 'index'])->name('booking.user');


// Route untuk halaman login
Route::get('/login/admin', function () {
    return view('login'); // View untuk halaman login
});

Route::get('admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
// Route Admin - Hanya bisa diakses setelah login
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('galeri', GaleriController::class);
    Route::get('/home/admin/tambahgaleri', [GaleriController::class, 'index'])->name('tambahgaleri');

    Route::resource('produkdekor', ProdukDekorController::class);
    Route::get('/home/admin/tambahdekor', [ProdukDekorController::class, 'index'])->name('tambahdekor');

    Route::resource('produkrias', ProdukRiasController::class);
    Route::get('/home/admin/tambahrias', [ProdukRiasController::class, 'index'])->name('tambahrias');

    Route::get('/admin/hubungikami', [HubungiKamiController::class, 'index'])->name('hubungikami');
    Route::delete('/hubungikami/{id}', [HubungiKamiController::class, 'destroy'])->name('hubungikami.destroy');
    Route::get('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');



Route::resource('booking', BookingController::class);
    Route::get('/home/admin/tambahbooking', [BookingController::class, 'create'])->name('tambahbooking');
    Route::get('/home/admin/booking', [BookingController::class, 'index'])->name('daftarbooking');
Route::put('/home/admin/booking/{id}', [BookingController::class, 'update'])->name('booking.update');
Route::delete('/home/admin/booking/{id}', [BookingController::class, 'destroy'])->name('booking.destroy');
});
