<?php

declare(strict_types=1);

use App\Http\Controllers\ActiveSubstanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MedicineApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Публічні маршрути автентифікації та читання
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/medicines', [MedicineApiController::class, 'index']);
    Route::get('/medicines/{medicine}', [MedicineApiController::class, 'show'])->whereNumber('medicine');
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/active-substances', [ActiveSubstanceController::class, 'index']);

    // Захищені маршрути (вимагають Bearer-токен Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/medicines', [MedicineApiController::class, 'store']);
        Route::put('/medicines/{medicine}', [MedicineApiController::class, 'update'])->whereNumber('medicine');
        Route::delete('/medicines/{medicine}', [MedicineApiController::class, 'destroy'])->whereNumber('medicine');

        Route::get('/orders', [OrderApiController::class, 'index']);
        Route::delete('/orders/{order}', [OrderApiController::class, 'destroy'])->whereNumber('order');
    });
});
