<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\PeminjamController;

Route::middleware('auth')->group(function () {
    // Buku routes
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
    
    // Peminjaman routes
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    
    // Daily Report routes
    Route::get('/daily-report', [DailyReportController::class, 'index'])->name('daily-report.index');
    Route::post('/daily-report', [DailyReportController::class, 'store'])->name('daily-report.store');
    Route::get('/daily-report/peminjaman-count', [DailyReportController::class, 'getPeminjamanCount'])->name('daily-report.peminjaman-count');
    
    // Peminjam routes
    Route::get('/peminjam', [PeminjamController::class, 'index'])->name('peminjam.index');
    Route::post('/peminjam', [PeminjamController::class, 'store'])->name('peminjam.store');
    Route::get('/peminjam/{id}/edit', [PeminjamController::class, 'edit'])->name('peminjam.edit');
    Route::put('/peminjam/{id}', [PeminjamController::class, 'update'])->name('peminjam.update');
    Route::delete('/peminjam/{id}', [PeminjamController::class, 'destroy'])->name('peminjam.destroy');
});


Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])
    ->middleware('auth')
    ->name('dashboard.stats');

Route::get('/dashboard/notifications', [DashboardController::class, 'getNotifications'])
    ->middleware('auth')
    ->name('dashboard.notifications');
