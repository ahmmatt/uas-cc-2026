<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::post('/memos', [PortalController::class, 'storeMemo'])->name('memos.store');
Route::get('/api/health', [PortalController::class, 'health'])->name('portal.health');
