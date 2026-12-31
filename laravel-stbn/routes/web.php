<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\StartupController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Halaman publik Portal STBN
Route::get('/', [PortalController::class, 'index'])->name('home');

// Autentikasi admin sederhana (session guard bawaan, tanpa paket tambahan)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::post('logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // CRUD modul startups — seluruh route dilindungi middleware auth
    Route::middleware('auth')->group(function () {
        Route::resource('startups', StartupController::class)->except(['show']);
    });
});
