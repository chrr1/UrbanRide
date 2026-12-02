<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Health check endpoint untuk verifikasi koneksi Frontend Next.js <-> Backend Laravel
Route::get('/health', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'UrbanRide API is running',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Aktifkan kembali setelah `composer require laravel/sanctum` dijalankan:
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
