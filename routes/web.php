<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () { return redirect('/login'); });

// Route untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'postRegister'])->name('register.proses');
});

// Route untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Akses Admin & Petugas
    Route::middleware('role:administrator,petugas')->group(function () {
        Route::resource('buku', BukuController::class);
        Route::get('/laporan-cetak', [BukuController::class, 'laporan'])->name('laporan.cetak');
    });

    // Akses Peminjam
    Route::middleware('role:peminjam')->group(function () {
        Route::get('/home', [PeminjamanController::class, 'index'])->name('home');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    });
});