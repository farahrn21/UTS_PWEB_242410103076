<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda mendaftarkan rute web untuk aplikasi Anda.
|
*/

// Route default, arahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk menampilkan halaman login
Route::get('/login', [PageController::class, 'showLogin'])->name('login');

// Route untuk memproses data login (menggunakan POST)
Route::post('/handle-login', [PageController::class, 'handleLogin'])->name('handle.login');

// Route untuk halaman-halaman utama
// Semua route ini memanggil method di PageController
Route::get('/dashboard', [PageController::class, 'showDashboard'])->name('dashboard');
Route::get('/profile', [PageController::class, 'showProfile'])->name('profile');
// BENAR (Perbaikan)
Route::get('/pengelolaan', [PageController::class, 'showPengelolaan'])->name('pengelolaan');
