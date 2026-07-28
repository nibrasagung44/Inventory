<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('inventory.index'));

Route::middleware('guest')->prefix('pencatatan')->group(function () {
    Route::get('/login', [GoogleAuthController::class, 'login'])->name('login');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::post('/pencatatan/logout', [GoogleAuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/doku/notifications', [PaymentController::class, 'notification'])->name('doku.notification');

Route::middleware('auth')->group(function () {
    Route::prefix('pencatatan')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::post('/items', [InventoryController::class, 'store'])->name('store');
        Route::post('/items/{item}/movement', [InventoryController::class, 'movement'])->name('movement');
    });

    Route::prefix('cetak-laporan')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/stok', [ReportController::class, 'stock'])->name('stock');
        Route::get('/mutasi', [ReportController::class, 'movements'])->name('movements');
    });

    Route::prefix('pembayaran')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::post('/', [PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}', [PaymentController::class, 'show'])->name('show');
        Route::post('/{payment}/refresh-status', [PaymentController::class, 'refreshStatus'])->name('refresh-status');
    });

    Route::prefix('notifikasi-chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::post('/messages', [ChatController::class, 'store'])->name('store');
        Route::post('/notifications/{notification}/read', [ChatController::class, 'markRead'])->name('read');
    });
});
