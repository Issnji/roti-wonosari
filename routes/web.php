<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuImageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;

// Prioritas dari kodemu
Route::get('/', function () {
    return view('auth.register');
});

// ===== Halaman untuk tamu (belum login) dari gambar =====
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// ===== Halaman yang wajib login =====
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    

    // Route produk user dari kodemu
    Route::get('/user/produk', [PostController::class, 'pelanggan'])->name('produk');
    Route::get('/user/produk', [PostController::class, 'user'])->name('user.produk');
    Route::get('/user/produk/search', [PostController::class, 'search'])->name('user.produk.search');
    Route::get('/user/produk/{id}', [PostController::class, 'show'])->name('user.produk.show');
});

// ===== Halaman khusus Admin dari kodemu =====
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');

    Route::get('/coba', [PostController::class, 'coba'])->name('coba');
    Route::get('/coba/search', [PostController::class, 'search'])->name('coba.search');
    Route::get('/coba/create', [PostController::class, 'create'])->name('coba.create');
    Route::post('/coba', [PostController::class, 'store'])->name('coba.store');
    Route::get('/coba/{id}', [PostController::class, 'show'])->name('coba.show');
    Route::get('/coba/{id}/edit', [PostController::class, 'edit'])->name('coba.edit');
    Route::put('/coba/{id}', [PostController::class, 'update'])->name('coba.update');
    Route::delete('/coba/{id}', [PostController::class, 'destroy'])->name('coba.destroy');

    Route::post('/coba/{roti}/images', [MenuImageController::class, 'store'])->name('menus.images.store');
    Route::delete('/menu-images/{menuImage}', [MenuImageController::class, 'destroy'])->name('menu-images.destroy');
});