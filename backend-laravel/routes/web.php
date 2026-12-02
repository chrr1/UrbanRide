<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TripHistoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Halaman utama & publik
Route::get('/', fn () => Inertia::render('Home'))->name('home');
Route::get('/checkout', fn (Request $request) => Inertia::render('Checkout', [
    'routeId' => $request->query('routeId', ''),
]))->name('checkout');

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
