<?php

use App\Http\Controllers\CircularController;
use Filament\Pages\Auth\Register;
use App\Livewire\StudentCollectFees;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerformanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/circulars/{student}', [CircularController::class, 'index'])->name('circular.index');

// Route::get('/circular', [CircularController::class, 'index'])->name('circular');

Route::get('/fees/{student}', [FeesController::class, 'index'])->name('page');

Route::get('/performance/{student}', [PerformanceController::class, 'index'])->name('performance');

Route::get('/dashboard', [DashboardController:: class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
