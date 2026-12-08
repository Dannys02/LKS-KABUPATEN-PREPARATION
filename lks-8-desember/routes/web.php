<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RentalController;

Route::get('/', [PublicController::class, 'welcome'])->name('welcome');
Route::get('/{item}/detail', [PublicController::class, 'detail'])->name('welcome.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::prefix('/management')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

        // manajemen kategori
        Route::resource('/categories', CategoryController::class)->except('create', 'show', 'edit');
        Route::get('/categories/{categoryShow}/detail', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categories/{categoryEdit}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

        // manajemen item
        Route::resource('/items', ItemController::class)->except('create', 'show', 'edit');
        Route::get('/items/{itemShow}/detail', [ItemController::class, 'show'])->name('items.show');
        Route::get('/items/{itemEdit}/edit', [ItemController::class, 'edit'])->name('items.edit');

        // manajemen rental
        Route::resource('/rentals', RentalController::class)->except('create', 'show', 'edit');
        Route::get('/rentals/report', [RentalController::class, 'report'])->name('rentals.report');
        Route::get('/rentals/{rental}/cetak', [RentalController::class, 'cetak'])->name('rentals.cetak');
        Route::get('/rentals/{rentalEdit}/edit', [RentalController::class, 'edit'])->name('rentals.edit');

        Route::put('/rentals/{rental}/return', [RentalController::class, 'rentalReturn'])->name('rentals.return');

        // logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
