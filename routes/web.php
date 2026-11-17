<?php

use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WargaLaporanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

// Pengguna Terotentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return redirect(Auth::user()->dashboardRoute());
    })->name('dashboard');

    // Portal Warga
    Route::prefix('warga')->name('warga.')->middleware('role:warga')->group(function () {
        Route::get('/dashboard', [WargaLaporanController::class, 'index'])->name('dashboard');
        Route::get('/laporan/create', [WargaLaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [WargaLaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{laporan}', [WargaLaporanController::class, 'show'])->name('laporan.show');
        Route::delete('/laporan/{laporan}', [WargaLaporanController::class, 'destroy'])->name('laporan.destroy');
    });

    // Portal Atasan / Administrator
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminLaporanController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [AdminLaporanController::class, 'show'])->name('laporan.show');
        Route::patch('/laporan/{laporan}', [AdminLaporanController::class, 'update'])->name('laporan.update');
    });
});
