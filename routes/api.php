<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Ini akan mengambil controller dari app/Http/Controllers/AuthController.php
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| File ini HANYA berisi definisi Rute (penunjuk jalan).
| JANGAN tempel (paste) isi file AuthController.php di sini.
|
*/

// Rute Publik (Tidak perlu login)
// Ini akan mengarah ke .../api/register
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute Terproteksi (Harus sudah login dengan token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Anda bisa menambahkan rute API lain yang butuh login di sini
    // Contoh: Route::post('/bookings', [BookingController::class, 'store']);
});