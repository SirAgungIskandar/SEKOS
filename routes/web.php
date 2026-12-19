<?php

use App\Http\Controllers\loginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/login');

Route::get('/login', [loginController::class, 'index'])->name('login');
Route::post('/login', [loginController::class, 'login'])->name('login.attempt');
Route::post('/register', [loginController::class, 'store'])->name('register.store');
Route::post('/logout', [loginController::class, 'logout'])->name('logout')->middleware('auth');



Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::get('/pemesanan', function () {
    abort(404, 'Fitur pemesanan belum tersedia.');
})->name('pemesanan.index');

Route::get('/pembayaran', function () {
    abort(404, 'Fitur pembayaran belum tersedia.');
})->name('pembayaran.index');
