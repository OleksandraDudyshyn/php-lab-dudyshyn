<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\MedicineApiController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware(['throttle:60,1'])
    ->group(function () {
        Route::get('/health', [SystemController::class, 'health'])->name('health');

        Route::apiResource('medicines', MedicineApiController::class)
            ->except(['store'])
            ->whereNumber('medicine');

        Route::post('/medicines', [MedicineApiController::class, 'store'])
            ->middleware('medicine.license')
            ->name('medicines.store');
    });
