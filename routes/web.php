<?php

declare(strict_types=1);

use App\Http\Controllers\ActiveSubstanceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PharmacyReportController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/health', [SystemController::class, 'health'])->name('health');
Route::get('/system-info', [PharmacyReportController::class, 'systemInfo'])->name('system.info');

Route::resource('medicines', MedicineController::class)
    ->except(['store'])
    ->whereNumber('medicine');

Route::post('/medicines', [MedicineController::class, 'store'])
    ->middleware('medicine.license')
    ->name('medicines.store');

Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/{category}', [CategoryController::class, 'show'])
        ->whereNumber('category')
        ->name('show');
});

Route::get('/active-substances', [ActiveSubstanceController::class, 'index'])
    ->name('active-substances.index');

Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderController::class, 'show'])
        ->whereNumber('order')
        ->name('show');
});

Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
    Route::get('/', [PrescriptionController::class, 'index'])->name('index');
    Route::post('/', [PrescriptionController::class, 'store'])->name('store');
});
