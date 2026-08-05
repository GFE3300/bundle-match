<?php

use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\BundleComparisonController;
use Illuminate\Support\Facades\Route;

Route::get('bundles', [BundleComparisonController::class, 'index']);

Route::apiResource('carriers', CarrierController::class)->only(['index', 'show']);
Route::apiResource('devices', DeviceController::class)->only(['index', 'show']);
Route::apiResource('plans', PlanController::class)->only(['index', 'show']);
Route::apiResource('offers', OfferController::class)->only(['index', 'show']);
