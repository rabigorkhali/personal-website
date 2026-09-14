<?php

use App\Http\Controllers\FloodNepalController;
use Illuminate\Support\Facades\Route;

$floodDomain = config('flood.domain', 'flood-nepal.rabigorkhali.com.np');

Route::domain($floodDomain)->group(function () {
    Route::get('/', [FloodNepalController::class, 'index'])->name('flood.home');
    Route::get('/api/status', [FloodNepalController::class, 'api'])->name('flood.api');
});

Route::prefix('flood-nepal')->group(function () {
    Route::get('/', [FloodNepalController::class, 'index'])->name('flood.path.home');
    Route::get('/api/status', [FloodNepalController::class, 'api'])->name('flood.path.api');
});
