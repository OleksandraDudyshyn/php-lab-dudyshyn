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

// Діагностичний маршрут для перевірки перехоплення помилок Sentry від імені авторизованого користувача
Route::get('/sentry-test', SentryTestController::class)
    ->middleware('auth')
    ->name('sentry.test');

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
Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->whereNumber('category')
    ->name('categories.show');

Route::get('/manufacturers', [ManufacturerController::class, 'index'])->name('manufacturers.index');
Route::get('/active-substances', [ActiveSubstanceController::class, 'index'])->name('active-substances.index');

// Захищені маршрути модифікації даних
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