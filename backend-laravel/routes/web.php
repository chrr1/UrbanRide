<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TripHistoryController;
use Illuminate\Support\Facades\Route;

// Halaman utama, pencarian lokasi Solo, & checkout (data transit diambil dari database MySQL + Photon OSM)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/locations/search', [HomeController::class, 'searchLocations'])->name('locations.search');
Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');

// Autentikasi Inertia
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Transaksi tiket, dompet, dan riwayat perjalanan (butuh login)
Route::middleware('auth')->group(function () {
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::patch('/tickets/{ticketCode}/use', [TicketController::class, 'markUsed'])->name('tickets.use');
    Route::delete('/tickets/{ticketCode}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    Route::post('/tickets/clear', [TicketController::class, 'clearAll'])->name('tickets.clear');
    Route::post('/wallet/top-up', [TicketController::class, 'topUp'])->name('wallet.topup');

    Route::post('/trips', [TripHistoryController::class, 'store'])->name('trips.store');
    Route::delete('/trips/{tripHistory}', [TripHistoryController::class, 'destroy'])->name('trips.destroy');
});
