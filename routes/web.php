<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ✅ Named the home route to fix "Route [home] not defined."
Route::get('/', function () {
    return view('home'); // or 'welcome'
})->name('home');

// Dashboard route with auth & verified middleware
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes for authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Donor CRUD routes
Route::middleware('auth')->group(function () {
    Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');
    Route::get('/donors/create', [DonorController::class, 'create'])->name('donors.create');
    Route::post('/donors', [DonorController::class, 'store'])->name('donors.store');
    Route::get('/donors/{donor}/edit', [DonorController::class, 'edit'])->name('donors.edit');
    Route::put('/donors/{donor}', [DonorController::class, 'update'])->name('donors.update');
    Route::delete('/donors/{donor}', [DonorController::class, 'destroy'])->name('donors.destroy');
});

// Auth scaffolding (Breeze/Fortify/Jetstream etc.)
require __DIR__.'/auth.php';
