<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

// Home page -> go straight to the listings (guests are sent to the login page).
Route::get('/', function () {
    return redirect()->route('properties.index');
});

// Breeze redirects to "dashboard" after login/register, so we point it to All Listings.
Route::get('/dashboard', function () {
    return redirect()->route('properties.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Every route inside this group is protected: only logged-in users can access it.
Route::middleware('auth')->group(function () {
    // Real estate listings
    Route::get('/my-listings', [PropertyController::class, 'mine'])->name('properties.mine');
    Route::resource('properties', PropertyController::class)->except(['show']);

    // Breeze profile pages
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
