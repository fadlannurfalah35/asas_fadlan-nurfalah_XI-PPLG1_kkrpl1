<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Halaman utama menuju dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Halaman Dashboard
    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    // Halaman Data Guru
    Route::get('/guru', function () {
        return view('portofolio.guru');
    })->name('guru');

    // Halaman Profil
    Route::get('/profil', function () {
        return view('portofolio.profil');
    })->name('profil');

    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
