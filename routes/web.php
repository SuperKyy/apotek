<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MedicineController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::resource('categories', CategoryController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
    Route::resource('medicines', MedicineController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
});

require __DIR__.'/settings.php';
