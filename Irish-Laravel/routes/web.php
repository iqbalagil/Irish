<?php

use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [KatalogController::class, 'home'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->whereNumber('id')->name('katalog.show');
Route::get('/booking', [BookingController::class, 'publicIndex'])->name('booking.public');
Route::post('/booking', [BookingController::class, 'publicStore'])
    ->middleware(['auth.session', 'throttle:10,1'])
    ->name('booking.public.store');
Route::post('/booking/{id}/update', [BookingController::class, 'publicUpdate'])
    ->middleware(['auth.session', 'throttle:10,1'])
    ->name('booking.public.update');
Route::post('/booking/{id}/cancel', [BookingController::class, 'publicCancel'])
    ->middleware(['auth.session', 'throttle:10,1'])
    ->name('booking.public.cancel');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:10,1')
    ->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// API (JSON)
Route::prefix('api')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/checkout', [TransaksiController::class, 'checkout'])->middleware('throttle:15,1');
    Route::get('/feedback', [FeedbackController::class, 'index']);
    Route::post('/feedback', [FeedbackController::class, 'store'])->middleware('throttle:15,1');
    Route::post('/admin-profile', [AdminProfileController::class, 'update'])->middleware('auth.admin');
});

// Dashboard (protected by auth.admin)
Route::middleware('auth.admin')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::post('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    Route::get('/produk', [ProductController::class, 'dashboard'])->name('produk');
    Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
    Route::post('/produk/{id}/update', [ProductController::class, 'update'])->name('produk.update');
    Route::post('/produk/{id}/deactivate', [ProductController::class, 'deactivate'])->name('produk.deactivate');

    Route::get('/booking', [BookingController::class, 'index'])->name('booking');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/{id}/update', [BookingController::class, 'update'])->name('booking.update');
    Route::post('/booking/{id}/delete', [BookingController::class, 'destroy'])->name('booking.delete');
    Route::post('/booking/{id}/status', [BookingController::class, 'updateBookingStatus'])->name('booking.status');

    Route::get('/feedback', [FeedbackController::class, 'dashboard'])->name('feedback');

    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/produk', [LaporanController::class, 'produk'])->name('laporan.produk');
});
