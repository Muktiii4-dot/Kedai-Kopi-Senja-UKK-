<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login/kasir', [UserController::class, 'showKasirLoginFrom'])
    ->name('login.kasir');
Route::post('/login/kasir', [UserController::class, 'login'])
    ->name('login.kasir.submit');

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/input-pesanan', [UserController::class, 'input-pesanan']);
});

Route::get('/login/manager', [UserController::class, 'showManagerLoginForm'])
    ->name('login.manager');
Route::post('/login/manager', [UserController::class, 'login'])
    ->name('login.manager.submit');

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/laporan', [UserController::class, 'laporan']);
});