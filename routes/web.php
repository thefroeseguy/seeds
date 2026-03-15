<?php

use App\Http\Controllers\PrayerRequestController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/prayer-requests', [PrayerRequestController::class, 'index'])->name('prayers.index');
    Route::post('/prayers-requests', [PrayerRequestController::class, 'store'])->name('prayers.store');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
