<?php

use App\Http\Controllers\ClinicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ClinicController::class, 'index'])->name('clinic.index');
Route::post('/patients', [ClinicController::class, 'storePatient'])->name('patients.store');
Route::post('/records/upload', [ClinicController::class, 'uploadRecord'])->name('records.upload');
Route::get('/records/{record}/download', [ClinicController::class, 'downloadRecord'])->name('records.download');
Route::get('/api/health', [ClinicController::class, 'health'])->name('clinic.health');
