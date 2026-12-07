<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\RentalController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::prefix('management')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // manajemen kategori
        Route::resource('/categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::get('categories/{categoryShow}/detail', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('categories/{categoryEdit}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

        // manajemen peralatan
        Route::resource('/equipments', EquipmentController::class)->except(['create', 'show', 'edit']);
        Route::get('equipments/{equipmentShow}/detail', [EquipmentController::class, 'show'])->name('equipments.show');
        Route::get('equipments/{equipmentEdit}/edit', [EquipmentController::class, 'edit'])->name('equipments.edit');

        // manajemen transaksi
        Route::resource('/rentals', RentalController::class)->except(['create', 'show', 'edit']);
        Route::get('rentals/{rentalShow}/detail', [RentalController::class, 'show'])->name('rentals.show');
        Route::get('rentals/{rentalEdit}/edit', [RentalController::class, 'edit'])->name('rentals.edit');
        Route::put('rentals/{rental}/return', [RentalController::class, 'rentalReturn'])->name('rentals.return');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
