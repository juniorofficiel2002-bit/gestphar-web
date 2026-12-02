<?php

use App\Http\Controllers\Api\LicenseController;
use Illuminate\Support\Facades\Route;

// Routes de licence (publiques)
Route::post('/licence/verifier', [LicenseController::class, 'verifier']);
Route::post('/licence/reinitialiser', [LicenseController::class, 'reinitialiser']);

// Route de santé
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'timestamp' => now()->toIso8601String(),
    ]);
});