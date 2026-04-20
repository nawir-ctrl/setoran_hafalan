<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\PembinaController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisHafalanController;
use App\Http\Controllers\ProfilPesantrenController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

// Dashboard (Bisa diakses semua role yang sudah login)
Route::get('/dashboard', DashboardController::class)->middleware(['auth'])->name('dashboard');

// --- GRUP MIDDLEWARE AUTH (Harus Login) ---
Route::middleware('auth')->group(function () {

    // 1. KHUSUS ROLE: ADMIN
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('admin/users', UserController::class)->except(['show']);
        Route::resource('admin/santri', SantriController::class)->except(['show']);
        Route::resource('admin/pembina', PembinaController::class)->except(['show']);
        Route::resource('admin/jenis-hafalan', JenisHafalanController::class)->except(['show']);
        Route::get('admin/profil-pesantren', [ProfilPesantrenController::class, 'edit'])->name('profil-pesantren.edit');
        Route::patch('admin/profil-pesantren', [ProfilPesantrenController::class, 'update'])->name('profil-pesantren.update');
    });

    // 2. KHUSUS ROLE: ADMIN & PEMBINA
    Route::middleware(['role:admin,pembina'])->group(function () {
        Route::get('/setoran/create', [SetoranController::class, 'create'])->name('setoran.create');
        Route::post('/setoran', [SetoranController::class, 'store'])->name('setoran.store');
        Route::get('/setoran/{setoran}/edit', [SetoranController::class, 'edit'])->name('setoran.edit');
        Route::patch('/setoran/{setoran}', [SetoranController::class, 'update'])->name('setoran.update');
        Route::delete('/setoran/{setoran}', [SetoranController::class, 'destroy'])->name('setoran.destroy');
    });

    // 3. KHUSUS ROLE: SANTRI & PEMBINA (Melihat Riwayat/Rekap)
    Route::get('/setoran/riwayat', [SetoranController::class, 'index'])->name('setoran.index');
    Route::get('/setoran/rekap', [SetoranController::class, 'rekap'])->name('setoran.rekap');
    Route::get('/setoran/rekap/pdf', [SetoranController::class, 'downloadRekapPdf'])->name('setoran.rekap.pdf');

    // 4. PROFILE SETTINGS (Bawaan Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
