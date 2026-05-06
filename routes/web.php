<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ================= GUEST =================
Route::middleware('guest')->group(function () {

    // VIEW
    Route::get('/register', fn() => view('auth.register'))
        ->name('register');

    Route::get('/login', fn() => view('auth.login'))
        ->name('login');

    // AUTH
    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login', [AuthController::class, 'login']);

});

// ================= AUTHENTICATED & ADMIN =================
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [AuthController::class, 'me'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// ================= HOME =================
Route::get('/', fn() => view('welcome'));