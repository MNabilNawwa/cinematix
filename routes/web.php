<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PemesananController;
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
    Route::resource('pemesanans', PemesananController::class)->except('show');
    Route::post('/pemesanans/{pemesanan}/ajukan-batal', [PemesananController::class, 'ajukanBatal'])->name('pemesanans.ajukan-batal');
    Route::get('/film/{film}/jadwal', [CheckoutController::class, 'pilihJadwal'])->name('checkout.jadwals');
    Route::get('/checkout/{jadwal}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{jadwal}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pemesanans/{pemesanan}/tiket', [CheckoutController::class, 'tiket'])->name('checkout.tiket');
});

// Khusus admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('films', FilmController::class)->except('show');
    Route::resource('studios', StudioController::class)->except('show');
    Route::resource('jadwals', JadwalController::class)->except('show');
    Route::get('/jadwals/{jadwal}/kursi', [JadwalController::class, 'kursi'])->name('jadwals.kursi');
    Route::post('/jadwals/{jadwal}/reset-kursi', [JadwalController::class, 'resetKursi'])->name('jadwals.reset-kursi');
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::post('/pemesanans/{pemesanan}/setujui-batal', [PemesananController::class, 'setujuiBatal'])->name('pemesanans.setujui-batal');
    Route::post('/pemesanans/{pemesanan}/tolak-batal', [PemesananController::class, 'tolakBatal'])->name('pemesanans.tolak-batal');
});

require __DIR__.'/auth.php';