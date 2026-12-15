<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\GiftController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [GiftController::class, 'index'])->name('dashboard');
    Route::post('/gifts', [GiftController::class, 'store'])->name('gifts.store');
    Route::put('/gifts/{gift}', [GiftController::class, 'update'])->name('gifts.update');
    Route::patch('/gifts/{gift}/toggle', [GiftController::class, 'toggle'])->name('gifts.toggle');
    Route::delete('/gifts/{gift}', [GiftController::class, 'destroy'])->name('gifts.destroy');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
