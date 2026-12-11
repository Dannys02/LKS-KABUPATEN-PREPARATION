<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\Controller;

Route::get('/', [PublicController::class, 'welcome']);
Route::get('/item{item}/detail', [PublicController::class, 'detail'])->name('welcome.detail');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');

    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::prefix('management')->group(function () {
        Route::get('/dashboard', [Controller::class, 'dashboard'])->name('dashboard');

        // manajemen kategori
        Route::resource('/categories', CategoryController::class)->except('show', 'create', 'edit');;
        Route::get('/categories/{categoryEdit}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::get('/categories/{categoryShow}/detail', [CategoryController::class, 'show'])->name('categories.show');

        // manajemen item
        Route::resource('/items', ItemController::class)->except('show', 'create', 'edit');;
        Route::get('/items/{itemEdit}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::get('/items/{itemShow}/detail', [ItemController::class, 'show'])->name('items.show');

        // manajemen rental
        Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::get('/rentals/{rentalEdit}/edit', [RentalController::class, 'edit'])->name('rentals.edit');
        Route::put('/rentals/{rental}', [RentalController::class, 'update'])->name('rentals.update');
        Route::delete('/rentals/{rental}', [RentalController::class, 'destroy'])->name('rentals.destroy');
        Route::post('/rentals/{rental}', [RentalController::class, 'rentalReturn'])->name('rentals.return');

        Route::get('/rentals/{rentalShow}/cetak', [RentalController::class, 'show'])->name('rentals.show');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
