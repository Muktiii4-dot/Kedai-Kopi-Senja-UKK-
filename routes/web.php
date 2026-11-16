<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login/kasir', [UserController::class, 'showKasirLoginForm'])
    ->name('login.kasir');
Route::post('/login/kasir', [UserController::class, 'login'])
    ->name('login.kasir.submit');

Route::get('/login/manager', [UserController::class, 'showManagerLoginForm'])
    ->name('login.manager');
Route::post('/login/manager', [UserController::class, 'login'])
    ->name('login.manager.submit');

Route::post('/logout', [userController::class, 'logout'])
    ->name('logout');