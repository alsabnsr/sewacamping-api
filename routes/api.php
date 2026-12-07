<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\AlatCampingController;
use App\Http\Controllers\Api\PenyewaanController;
use App\Http\Controllers\Api\DetailPenyewaanController;

Route::apiResource('pelanggan', PelangganController::class);
Route::apiResource('alat-camping', AlatCampingController::class);
Route::apiResource('penyewaan', PenyewaanController::class);
Route::apiResource('detail-penyewaan', DetailPenyewaanController::class);