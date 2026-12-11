<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurusanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JurusanController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [JurusanController::class, 'dashboard'])->name('dashboard');
    Route::get('/guru', [JurusanController::class, 'guruIndex'])->name('guru.index');
    Route::get('/guru/{slug}', [JurusanController::class, 'guruShow'])->name('guru.show');
    Route::get('/about', [JurusanController::class, 'about'])->name('about');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});