<?php

use App\Http\Controllers\BundleComparisonController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;

Route::get('bundles', [BundleComparisonController::class, 'index']);

// Public catalog reads
Route::apiResource('carriers', CarrierController::class)->only(['index', 'show']);
Route::apiResource('devices', DeviceController::class)->only(['index', 'show']);
Route::apiResource('plans', PlanController::class)->only(['index', 'show']);
Route::apiResource('offers', OfferController::class)->only(['index', 'show']);

// Protected catalog mutations
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('carriers', CarrierController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('devices', DeviceController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('plans', PlanController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('offers', OfferController::class)->only(['store', 'update', 'destroy']);
});
