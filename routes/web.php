<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
Route::get('/transactions/{transaction}/receipt', [PosController::class, 'downloadReceipt'])->name('pos.receipt');
Route::get('/api/products', [PosController::class, 'productsApi'])->name('pos.api.products');
Route::get('/api/health', [PosController::class, 'health'])->name('pos.health');
