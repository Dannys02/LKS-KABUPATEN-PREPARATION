<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalDetailController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        if (Auth::check()) {
            return redirect()->route('products.index');
        }
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        if (Auth::check()) {
            return redirect()->route('products.index');
        }
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class)->except(['show', 'create']);
    Route::resource('rentals', RentalController::class)->except(['create']);
    Route::patch('/rentals/{rental}/return', [RentalController::class, 'returnRental'])->name('rentals.return');
    Route::post('/rentals/{rental}/details', [RentalDetailController::class, 'store'])->name('rental.details.store');
    Route::get('/report', [RentalController::class, 'report'])->name('rentals.report');
    Route::get('/rentals/{rental}/receipt', [RentalController::class, 'receipt'])->name('rentals.receipt');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile/email', [AuthController::class, 'updateEmail'])->name('profile.email');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
