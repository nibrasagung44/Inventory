<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('inventory.index'));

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

Route::prefix('notifikasi-chat')->name('chat.')->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('index');
    Route::post('/messages', [ChatController::class, 'store'])->name('store');
    Route::post('/notifications/{notification}/read', [ChatController::class, 'markRead'])->name('read');
});
