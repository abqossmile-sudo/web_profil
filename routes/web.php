<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\DataDiri;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\Kontak;
use App\Http\Controllers\Ai;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;


// Amin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::middleware(['auth','is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', App\Http\Controllers\Admin\UserController::class)
        ->name('index', 'users.index')
        ->name('create', 'users.create')
        ->name('store', 'users.store')
        ->name('update', 'users.update')
        ->name('destroy', 'users.destroy');
    });
});
// Rute Halaman Utama & Lainnya
Route::get('/', [Beranda::class, 'index'])->name('Beranda');
Route::get('/DataDiri', [DataDiri::class, 'index'])->name('DataDiri');
Route::get('/Kontak', [Kontak::class, 'index'])->name('Kontak');
Route::get('/Ai', [Ai::class, 'index'])->name('Ai');

// Rute Lengkap untuk Aktivitas (Index, Create, Store, Edit, Update)
Route::get('/Aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');
Route::get('/Aktivitas/create', [AktivitasController::class, 'create'])->name('aktivitas.create');
Route::post('/Aktivitas', [AktivitasController::class, 'store'])->name('aktivitas.store');
Route::get('/Aktivitas/{aktivitas}/edit', [AktivitasController::class, 'edit'])->name('aktivitas.edit');
Route::put('/Aktivitas/{aktivitas}', [AktivitasController::class, 'update'])->name('aktivitas.update');
Route::delete('/Aktivitas/{aktivitas}', [AktivitasController::class, 'destroy'])->name('aktivitas.destroy');