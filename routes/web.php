<?php

declare(strict_types=1);

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\SentryTestController;
use App\Http\Controllers\Web\ActiveSubstanceController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ManufacturerController;
use App\Http\Controllers\Web\MedicineController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\PharmacyReportController;
use App\Http\Controllers\Web\PrescriptionController;
use App\Http\Controllers\Web\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/health', HealthCheckController::class)->name('health');
Route::get('/system-info', [PharmacyReportController::class, 'systemInfo'])->name('system.info');

// Сесійна автентифікація
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Публічні маршрути перегляду (Route Model Binding)
Route::resource('medicines', MedicineController::class)
    ->only(['index', 'show'])
    ->whereNumber('medicine');

Route::resource('categories', CategoryController::class)
    ->only(['index', 'show'])
    ->whereNumber('category');

Route::resource('manufacturers', ManufacturerController::class)
    ->only(['index']);

Route::get('/active-substances', [ActiveSubstanceController::class, 'index'])
    ->name('active-substances.index');

// Захищені маршрути зміни даних (гостей перенаправить на /login)
Route::middleware('auth')->group(function () {
    Route::resource('medicines', MedicineController::class)
        ->only(['create', 'edit', 'update', 'destroy'])
        ->whereNumber('medicine');

    Route::resource('medicines', MedicineController::class)
        ->only(['store'])
        ->middleware('medicine.license');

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

    // Діагностика Sentry (ЛР №9) — виняток генерується лише в локальному середовищі
    Route::get('/sentry-test', SentryTestController::class)->name('sentry.test');
});
