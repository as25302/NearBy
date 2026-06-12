<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\ServiceProviderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Main Business Owner Dashboard Route mapped to your Controller
Route::get('/dashboard', [BusinessController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('business.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('/bookings/{booking}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/bookings/{booking}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/business/create', [BusinessController::class, 'create'])->name('businesses.create');
    Route::post('/business', [BusinessController::class, 'store'])->name('business.store');
    Route::get('/providers/create', [ServiceProviderController::class, 'create'])->name('providers.create');
    Route::post('/providers', [ServiceProviderController::class, 'store'])->name('providers.store');
});

require __DIR__.'/auth.php';