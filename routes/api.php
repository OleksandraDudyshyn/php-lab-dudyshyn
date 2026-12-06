<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogApiController;
use App\Http\Controllers\Api\V1\MedicineApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\SentryTestController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Публічна автентифікація
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Публічне читання
    Route::apiResource('medicines', MedicineApiController::class)
        ->only(['index', 'show'])
        ->whereNumber('medicine');
    Route::get('/categories', [CatalogApiController::class, 'categories'])->name('categories.index');
    Route::get('/active-substances', [CatalogApiController::class, 'activeSubstances'])->name('active-substances.index');

    // Захищені операції (Bearer-токен Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('medicines', MedicineApiController::class)
            ->except(['index', 'show'])
            ->whereNumber('medicine');

        Route::apiResource('orders', OrderApiController::class)
            ->except(['update'])
            ->whereNumber('order');

        Route::get('/sentry-test', SentryTestController::class)->name('sentry.test');
    });
});
