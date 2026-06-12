<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\ServiceProviderController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [BusinessController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('business.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Client routes
    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('/bookings/{booking}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/bookings/{booking}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Owner routes
    Route::get('/business/create', [BusinessController::class, 'create'])->name('businesses.create');
    Route::post('/business', [BusinessController::class, 'store'])->name('business.store');
    Route::get('/providers/create', [ServiceProviderController::class, 'create'])->name('providers.create');
    Route::post('/providers', [ServiceProviderController::class, 'store'])->name('providers.store');
    Route::resource('services', ServiceController::class);

    // Provider routes
    Route::get('/provider/dashboard', [ProviderController::class, 'dashboard'])->name('provider.dashboard');
    Route::patch('/provider/bookings/{booking}/status', [ProviderController::class, 'updateStatus'])->name('provider.updateStatus');
});

require __DIR__.'/auth.php';
