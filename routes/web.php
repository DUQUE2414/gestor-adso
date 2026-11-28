<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AprendizController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('aprendices.index'));

Route::middleware('auth')->group(function () {
    Route::resource('aprendices', AprendizController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:manage-users')
        ->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });
});

require __DIR__.'/auth.php';