<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\MainanController;
use Illuminate\Support\Facades\Route;

// Halaman toko publik.
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/koleksi', [FrontendController::class, 'koleksi'])->name('koleksi');
Route::redirect('/mainan', '/koleksi')->name('mainan.redirect');
Route::get('/mainan/{mainan}', [FrontendController::class, 'detail'])
    ->whereNumber('mainan')
    ->name('mainan.detail');
Route::get('/tentang', [FrontendController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

// Autentikasi manual.
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel admin (wajib login).
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/mainan');

    // Daftarkan sebelum resource agar tidak dianggap sebagai {mainan}.
    Route::get('mainan/export-pdf', [MainanController::class, 'exportPdf'])->name('mainan.export-pdf');

    Route::resource('mainan', MainanController::class)
        ->parameters(['mainan' => 'mainan'])
        ->whereNumber('mainan');
});
