<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;


Route::get('/', [HomeController::class, 'index']);

Route::get('/game/{slug}', [HomeController::class, 'detail']);

Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/{invoice_number}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::post('/transaction/{id}', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
});
