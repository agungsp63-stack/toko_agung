<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Hanya untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route Riwayat Transaksi Keluar-Masuk Stok
    Route::get('/riwayat', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/riwayat', [TransactionController::class, 'store'])->name('transactions.store');

    Route::get('/products/export-pdf', [ProductController::class, 'exportPdf'])->name('products.exportPdf');

    Route::resource('products', ProductController::class)
        ->except(['create', 'show', 'edit']);
});
