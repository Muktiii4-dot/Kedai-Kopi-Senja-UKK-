<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\kasir\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\manager\BahanController;
use App\Http\Controllers\manager\LaporanController;
use App\Http\Controllers\manager\MenuController;
use App\Http\Controllers\manager\ResepController;

Route::get('/', function () {
    return view('welcome');
});

// Route Login & Logout User //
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


// Route kasir //
Route::controller(OrderController::class)->group(function () {
    Route::get('/input-pesanan/kasir', 'inputPesanan')->name('kasir.input-pesanan');
    Route::post('/simpan-pesanan/kasir', 'store')->name('kasir.simpan-pesanan');
    Route::get('/list-pesanan/kasir', 'listpesanan')->name('kasir.list-pesanan');
    Route::get('/pesanan/{order}', 'show')->name('kasir.pesanan.show');
    Route::patch('/pesanan/{order}/status', 'updateStatus')->name('kasir.pesanan.status');
});

Route::controller(UserController::class)->group(function () {
    Route::get('/pengaturan', [UserController::class, 'pengaturanKasir'])->name('kasir.pengaturan');
    Route::post('/pengaturan/password', [UserController::class, 'updatePassword'])->name('kasir.password.update');
    Route::get('/reset-password-pelanggan', [UserController::class, 'resetPasswordKasir'])->name('kasir.reset-password');
    Route::post('/reset-password-pelanggan/{customer}', [UserController::class, 'resetCustomerPassword'])->name('kasir.reset-password.customer');
});

// Route manager //
Route::controller(BahanController::class)->group(function () {
    Route::get('/kelola-bahan/manager', 'index')->name('manager.kelola-bahan');
    Route::get('/tambah-bahan/manager', 'create')->name('manager.tambah-bahan');
    Route::post('/bahan/manager', 'store')->name('manager.bahan.store');
    Route::get('/edit-bahan/{ingredient}/manager', 'edit')->name('manager.bahan.edit');
    Route::put('/bahan/{ingredient}/manager', 'update')->name('manager.bahan.update');
    Route::delete('/bahan/{ingredient}/manager', 'destroy')->name('manager.bahan.destroy');
});

Route::controller(MenuController::class)->group(function () {
    Route::get('/kelola-menu/manager', 'index')->name('manager.kelola-menu');
    Route::get('/tambah-menu/manager', 'create')->name('manager.tambah-menu');
    Route::post('/menu/manager', 'store')->name('manager.menu.store');
    Route::get('/edit-menu/{menu}/manager', 'edit')->name('manager.menu.edit');
    Route::put('/menu/{menu}/manager', 'update')->name('manager.menu.update');
    Route::patch('/menu/{menu}/status/manager', 'toggle')->name('manager.menu.toggle');
    Route::delete('/menu/{menu}/manager', 'destroy')->name('manager.menu.destroy');
});

Route::controller(ResepController::class)->group(function () {
    Route::get('/kelola-resep/manager', 'index')->name('manager.kelola-resep');
    Route::get('/tambah-resep/manager', 'create')->name('manager.tambah-resep');
    Route::post('/resep/manager', 'store')->name('manager.resep.store');
    Route::get('/edit-resep/{recipe}/manager', 'edit')->name('manager.resep.edit');
    Route::put('/resep/{recipe}/manager', 'update')->name('manager.resep.update');
    Route::delete('/resep/{recipe}/manager', 'destroy')->name('manager.resep.destroy');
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