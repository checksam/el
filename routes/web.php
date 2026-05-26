<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Routes untuk autentikasi (public)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Routes untuk yang sudah login (protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Redirect root ke dashboard jika login, ke login jika belum
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});
