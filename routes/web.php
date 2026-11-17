<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\kasir\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Login & Logout User //
Route::get('/login/kasir', [UserController::class, 'showKasirLoginForm'])
    ->name('login');
Route::post('/login/kasir', [UserController::class, 'login'])
    ->name('login.kasir.submit');

Route::get('/login/manager', [UserController::class, 'showManagerLoginForm'])
    ->name('login');
Route::post('/login/manager', [UserController::class, 'login'])
    ->name('login.manager.submit');

Route::post('/logout', [userController::class, 'logout'])
    ->name('logout');


// Route kasir //
Route::controller(OrderController::class)->group(function () {
    Route::get('/input-pesanan/kasir', 'inputPesanan')->name('kasir.input-pesanan');
    Route::post('/simpan-pesanan/kasir', 'store')->name('kasir.simpan-pesanan');
    Route::get('/list-pesanan/kasir', 'listpesanan')->name('kasir.list-pesanan');
});


// Route manager //
Route::controller(BahanController::class)->group(function () {
    Route::get('/kelola-bahan/manager', 'index')->name('manager.kelola-bahan');
    Route::get('/tambah-bahan/manager', 'create')->name('manager.tambah-bahan');
});

Route::controller(MenuController::class)->group(function () {
    Route::get('/kelola-menu/manager', 'index')->name('manager.kelola-menu');
    Route::get('/tambah-menu/manager', 'create')->name('manager.tambah-menu');
});

Route::controller(ResepController::class)->group(function () {
    Route::get('/kelola-resep/manager', 'index')->name('manager.kelola-resep');
    Route::get('/tambah-resep/manager', 'create')->name('manager.tambah-resep');
});

Route::controller(LaporanController::class)->group(function () {
    Route::get('/laporan/manager', 'index')->name('manager.laporan');
});


// Route Pengaturan //
Route::controller(UserController::class)->group(function () {
    Route::get('/pengaturan/kasir', 'pengaturanKasir')->name('kasir.pengaturan');
    Route::get('/pengaturan/manager', 'pengaturanManager')->name('manager.pengaturan');
    Route::get('/reset-password/kasir', 'resetPasswordKasir')->name('kasir.reset-password');
});