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

Route::get('/kelola-bahan/manager', function () {
    return view('manager.kelola-bahan');
})->middleware('auth')->name('manager.kelola-bahan');

Route::get('/manager/tambah-bahan', function () {
    return view('manager.tambah-bahan');
})->name('manager.tambah-bahan');

Route::get('/kelola-menu/manager', function () {
    return view('manager.kelola-menu');
})->middleware('auth')->name('manager.kelola-menu');

Route::get('/manager/tambah-menu', function () {
    return view('manager.tambah-menu');
})->name('manager.tambah-menu');

Route::post('/logout', [userController::class, 'logout'])
    ->name('logout');