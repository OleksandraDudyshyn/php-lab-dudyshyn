<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MedicineApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\Web\ActiveSubstanceController;
use App\Http\Controllers\Web\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::apiResource('medicines', MedicineApiController::class)
        ->only(['index', 'show'])
        ->whereNumber('medicine');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/active-substances', [ActiveSubstanceController::class, 'index'])->name('active-substances.index');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('medicines', MedicineApiController::class)
            ->except(['index', 'show'])
            ->whereNumber('medicine');

        Route::apiResource('orders', OrderApiController::class)
            ->only(['index', 'destroy'])
            ->whereNumber('order');
    });
});