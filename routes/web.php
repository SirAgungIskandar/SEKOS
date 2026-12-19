<?php

use App\Http\Controllers\loginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [loginController::class, 'index'])->name('login');
Route::post('/login', [loginController::class, 'login'])->name('login.attempt');
Route::post('/login', [loginController::class, 'store'])->name('register.store');
Route::post('/logout', [loginController::class, 'logout'])->name('logout')->middleware('auth');
