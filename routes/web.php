<?php

use App\Http\Controllers\Dashboard\CriterionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\StudentController;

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

    // STUDENTS
    Route::get(
        '/dashboard/siswa',
        [StudentController::class, 'index'],
    )->name('dashboard.siswa.index');


    // CRITERIA
    Route::resource(
        '/dashboard/kriteria',
        CriterionController::class,
    )
        ->parameters([
            'kriteria' => 'criterion',
        ])
        ->except([
            'create',
            'edit',
            'show',
        ])
        ->names('dashboard.kriteria');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// ================= HOME =================
Route::get(
    '/',
    fn() => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'),
);