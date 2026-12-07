<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\AlatCampingController;

Route::apiResource('pelanggan', PelangganController::class);
Route::apiResource('alat-camping', AlatCampingController::class);
