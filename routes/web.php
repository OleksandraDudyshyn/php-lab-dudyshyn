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
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/health', [SystemController::class, 'health'])->name('health');
Route::get('/system-info', [PharmacyReportController::class, 'systemInfo'])->name('system.info');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Публічні маршрути перегляду
Route::resource('medicines', MedicineController::class)
    ->only(['index', 'show'])
    ->whereNumber('medicine');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->whereNumber('category')->name('categories.show');
Route::get('/manufacturers', [ManufacturerController::class, 'index'])->name('manufacturers.index');
Route::get('/active-substances', [ActiveSubstanceController::class, 'index'])->name('active-substances.index');

// Захищені маршрути зміни даних (гостей перенаправить на /login)
Route::middleware('auth')->group(function () {
    Route::resource('medicines', MedicineController::class)
        ->only(['create', 'edit', 'update', 'destroy'])
        ->whereNumber('medicine');

    Route::post('/medicines', [MedicineController::class, 'store'])
        ->middleware('medicine.license')
        ->name('medicines.store');

    Route::resource('categories', CategoryController::class)
        ->except(['index', 'show'])
        ->whereNumber('category');

    Route::resource('manufacturers', ManufacturerController::class)
        ->except(['index', 'show'])
        ->whereNumber('manufacturer');

    Route::resource('orders', OrderController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy'])
        ->whereNumber('order');

    Route::resource('prescriptions', PrescriptionController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->whereNumber('prescription');
});
