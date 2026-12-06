<?php

declare(strict_types=1);

use App\Http\Controllers\ActiveSubstanceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PharmacyReportController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/health', [SystemController::class, 'health'])->name('health');
Route::get('/system-info', [PharmacyReportController::class, 'systemInfo'])->name('system.info');

Route::resource('medicines', MedicineController::class)
    ->except(['store'])
    ->whereNumber('medicine');

Route::post('/medicines', [MedicineController::class, 'store'])
    ->middleware('medicine.license')
    ->name('medicines.store');

Route::resource('categories', CategoryController::class)->whereNumber('category');
Route::resource('manufacturers', ManufacturerController::class)->except(['show'])->whereNumber('manufacturer');
Route::get('/active-substances', [ActiveSubstanceController::class, 'index'])->name('active-substances.index');
Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->whereNumber('order');
Route::resource('prescriptions', PrescriptionController::class)->only(['index', 'create', 'store', 'destroy'])->whereNumber('prescription');
