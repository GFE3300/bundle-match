<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $db = true;
    } catch (\Exception $e) {
        $db = false;
    }

    try {
        Redis::connection()->ping();
        $redis = true;
    } catch (\Exception $e) {
        $redis = false;
    }

    return response()->json([
        'status' => 'ok',
        'database' => $db ? 'connected' : 'disconnected',
        'redis' => $redis ? 'connected' : 'disconnected',
    ]);
});
