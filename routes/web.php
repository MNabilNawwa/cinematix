<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Setelah login: admin ke panel Film, user biasa ke beranda
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('films.index')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Khusus admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('films', FilmController::class)->except('show');
    Route::resource('studios', StudioController::class)->except('show');
});

require __DIR__.'/auth.php';