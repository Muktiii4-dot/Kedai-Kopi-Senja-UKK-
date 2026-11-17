<?php

use App\Http\Controllers\BahanController;
use App\Http\Controllers\UserController;
use App\Models\Categori;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

// route fitur manager //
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

Route::get('/kelola-resep/manager', function () {
    return view('manager.kelola-resep');
})->middleware('auth')->name('manager.kelola-resep');

Route::get('/manager/tambah-resep', function () {
    return view('manager.tambah-resep');
})->name('manager.tambah-resep');

Route::get('/pengaturan/manager', function () {
    return view('manager.pengaturan');
})->middleware('auth')->name('manager.pengaturan');

Route::get('/laporan/manager', function () {
    return view('manager.laporan');
})->middleware('auth')->name('manager.laporan');


// route fitur kasir //
Route::get('/input-pesanan/kasir', function () {
    return view('kasir.input-pesanan');
})->middleware('auth')->name('kasir.input-pesanan');

Route::get('/list-pesanan/kasir', function () {
    return view('kasir.list-pesanan');
})->middleware('auth')->name('kasir.list-pesanan');

Route::get('/reset-password/kasir', function () {
    return view('kasir.reset-password');
})->middleware('auth')->name('kasir.reset-password');

Route::get('/pengaturan/kasir', function () {
    return view('kasir.pengaturan');
})->middleware('auth')->name('kasir.pengaturan');

Route::post('/logout', [userController::class, 'logout'])
    ->name('logout');
