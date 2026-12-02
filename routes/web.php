<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

    Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/keranjang/hapus/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');

 Route::post('/keranjang/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');