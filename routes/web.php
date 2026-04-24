<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\DendaController;

Route::get('/', function () { return view('welcome'); });

// --- Middleware Auth Global ---
Route::middleware('auth')->group(function () {
    
    // Redirect Dashboard Utama
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- GRUP ADMIN (Menggunakan Alias Middleware 'admin') ---
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('buku', BukuController::class);
        Route::resource('anggota', AnggotaController::class);
        Route::resource('peminjaman', PeminjamanController::class);
        Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    });

    // --- GRUP USER / SISWA ---
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        Route::get('/buku', [UserController::class, 'buku'])->name('buku');
        Route::get('/buku/{id}', [UserController::class, 'show'])->name('buku.show');
        Route::post('/buku/{id}/pinjam', [UserController::class, 'pinjam'])->name('buku.pinjam');
        Route::get('/riwayat', [UserController::class, 'riwayat'])->name('riwayat');
    });
});

require __DIR__.'/auth.php';