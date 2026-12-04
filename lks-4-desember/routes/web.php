<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RentalController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::prefix('/manajemen')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // manajemen kategori
        Route::resource('/categories', CategoryController::class)->except('create', 'edit', 'show');
        Route::get('/categories/{categoryShow}/detail', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categories/{categoryEdit}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

        // manajemen item
        Route::resource('/items', ItemController::class)->except('create', 'edit', 'show');
        Route::get('/items/{itemShow}/detail', [ItemController::class, 'show'])->name('items.show');
        Route::get('/items/{itemEdit}/edit', [ItemController::class, 'edit'])->name('items.edit');

        Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::put('/rentals/{rental}', [RentalController::class, 'rentalReturn'])->name('rentals.return');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
