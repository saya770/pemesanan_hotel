<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('beranda');});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () { return redirect()->route('admin.dashboard'); });
    Route::get('/index', function () { return redirect()->route('admin.dashboard'); });
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::middleware('auth', 'is_admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('kamar', KamarController::class)->names([
            'index' => 'kamar.index',
            'create' => 'kamar.create',
            'store' => 'kamar.store',
            'show' => 'kamar.show',
            'edit' => 'kamar.edit',
            'update' => 'kamar.update',
            'destroy' => 'kamar.destroy',
        ]);
        
        // Reservasi Routes
        Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
        Route::get('/reservasi/{reservasi}', [AdminReservasiController::class, 'show'])->name('reservasi.show');
        Route::get('/reservasi/{reservasi}/edit', [AdminReservasiController::class, 'edit'])->name('reservasi.edit');
        Route::get('/reservasi/{reservasi}/print', [AdminReservasiController::class, 'print'])->name('reservasi.print');
        Route::put('/reservasi/{reservasi}', [AdminReservasiController::class, 'update'])->name('reservasi.update');
        Route::delete('/reservasi/{reservasi}', [AdminReservasiController::class, 'destroy'])->name('reservasi.destroy');
        Route::post('/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.updateStatus');
        Route::get('/reservasi/export/csv', [AdminReservasiController::class, 'export'])->name('reservasi.export');
    });
});

// Public Routes
Route::get('/kamar', [App\Http\Controllers\KamartamuController::class, 'index'])->name('kamar.list');
Route::get('/reservasi/{kamar}', [App\Http\Controllers\ReservasiController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [App\Http\Controllers\ReservasiController::class, 'store'])->name('reservasi.store');
Route::get('/reservasi-success/{reservasi}', [App\Http\Controllers\ReservasiController::class, 'success'])->name('reservasi.success');
Route::get('/reservasi-print/{reservasi}', [App\Http\Controllers\ReservasiController::class, 'print'])->name('reservasi.print');
Route::get('/fasilitas', function () {return view('fasilitas');});
Route::get('/kontak', [App\Http\Controllers\KontakController::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [App\Http\Controllers\KontakController::class, 'kirim'])->name('kontak.kirim');