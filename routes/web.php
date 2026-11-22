<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\kasir\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\manager\BahanController;
use App\Http\Controllers\manager\LaporanController;
use App\Http\Controllers\manager\MenuController;
use App\Http\Controllers\manager\ResepController;
use App\Http\Controllers\manager\ImportController;
use App\Http\Controllers\manager\PurchaseController;
use App\Http\Controllers\manager\SupplierPriceSyncController;

Route::get('/', function () {
    return view('welcome');
});

// Route Login & Logout Kasir dan Manager //
Route::get('/login/kasir', [UserController::class, 'showKasirLoginForm'])
    ->name('login.kasir');
Route::post('/login/kasir', [UserController::class, 'login'])
    ->name('login.kasir.submit');
Route::post('/logout/kasir', [UserController::class, 'logoutKasir'])
    ->name('kasir.logout');

Route::get('/login/manager', [UserController::class, 'showManagerLoginForm'])
    ->name('login.manager');
Route::post('/login/manager', [UserController::class, 'login'])
    ->name('login.manager.submit');
Route::post('/logout/manager', [UserController::class, 'logoutManager'])
    ->name('manager.logout');



Route::middleware(['auth', 'role:Kasir'])->group(function (): void {
// Route kasir untuk input pesanan //
    Route::get('/input-pesanan/kasir', [OrderController::class, 'inputPesanan'])->name('kasir.input-pesanan');
    Route::post('/simpan-pesanan/kasir', [OrderController::class, 'store'])->name('kasir.simpan-pesanan');
    Route::get('/list-pesanan/kasir', [OrderController::class, 'listpesanan'])->name('kasir.list-pesanan');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('kasir.pesanan.show');
    Route::patch('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('kasir.pesanan.status');

// Route kasir untuk ubah password akun sendiri dan untuk reset password pelanggan //
    Route::get('/pengaturan', [UserController::class, 'pengaturanKasir'])->name('kasir.pengaturan');
    Route::post('/pengaturan/password', [UserController::class, 'updatePassword'])->name('kasir.password.update');
    Route::get('/reset-password-pelanggan', [UserController::class, 'resetPasswordKasir'])->name('kasir.reset-password');
    Route::post('/reset-password-pelanggan/{customer}', [UserController::class, 'resetCustomerPassword'])->name('kasir.reset-password.customer');
});


Route::middleware(['auth', 'role:Manager'])->group(function (): void {
// Route manager untuk kelola bahan //
    Route::get('/kelola-bahan/manager', [BahanController::class, 'index'])->name('manager.kelola-bahan');
    Route::get('/tambah-bahan/manager', [BahanController::class, 'create'])->name('manager.tambah-bahan');
    Route::post('/bahan/manager', [BahanController::class, 'store'])->name('manager.bahan.store');
    Route::get('/edit-bahan/{ingredient}/manager', [BahanController::class, 'edit'])->name('manager.bahan.edit');
    Route::put('/bahan/{ingredient}/manager', [BahanController::class, 'update'])->name('manager.bahan.update');
    Route::delete('/bahan/{ingredient}/manager', [BahanController::class, 'destroy'])->name('manager.bahan.destroy');

// Route manager untuk kelola menu //
    Route::get('/kelola-menu/manager', [MenuController::class, 'index'])->name('manager.kelola-menu');
    Route::get('/tambah-menu/manager', [MenuController::class, 'create'])->name('manager.tambah-menu');
    Route::post('/menu/manager', [MenuController::class, 'store'])->name('manager.menu.store');
    Route::get('/edit-menu/{menu}/manager', [MenuController::class, 'edit'])->name('manager.menu.edit');
    Route::put('/menu/{menu}/manager', [MenuController::class, 'update'])->name('manager.menu.update');
    Route::patch('/menu/{menu}/status/manager', [MenuController::class, 'toggle'])->name('manager.menu.toggle');
    Route::delete('/menu/{menu}/manager', [MenuController::class, 'destroy'])->name('manager.menu.destroy');

// Route manager untuk kelola resep //
    Route::get('/kelola-resep/manager', [ResepController::class, 'index'])->name('manager.kelola-resep');
    Route::get('/tambah-resep/manager', [ResepController::class, 'create'])->name('manager.tambah-resep');
    Route::post('/resep/manager', [ResepController::class, 'store'])->name('manager.resep.store');
    Route::get('/edit-resep/{recipe}/manager', [ResepController::class, 'edit'])->name('manager.resep.edit');
    Route::put('/resep/{recipe}/manager', [ResepController::class, 'update'])->name('manager.resep.update');
    Route::delete('/resep/{recipe}/manager', [ResepController::class, 'destroy'])->name('manager.resep.destroy');

// Route manager untuk laporan //
    Route::get('/laporan/manager', [LaporanController::class, 'index'])->name('manager.laporan');

// Route manager untuk ubah password akun sendiri //
    Route::get('/pengaturan/manager', [UserController::class, 'pengaturanManager'])->name('manager.pengaturan');
    Route::post('/pengaturan/manager/password', [UserController::class, 'updatePassword'])->name('manager.password.update');

// Import CSV bahan, menu, resep //
    Route::post('/import/bahan/manager', [ImportController::class, 'bahan'])->name('manager.import.bahan');
    Route::post('/import/menu/manager', [ImportController::class, 'menu'])->name('manager.import.menu');
    Route::post('/import/resep/manager', [ImportController::class, 'resep'])->name('manager.import.resep');

// Pencatatan pembelian dan stok masuk //
Route::get('/pembelian/manager', [PurchaseController::class, 'index'])->name('manager.pembelian.index');
Route::get('/pembelian/tambah/manager', [PurchaseController::class, 'create'])->name('manager.pembelian.create');
Route::post('/pembelian/manager', [PurchaseController::class, 'store'])->name('manager.pembelian.store');
Route::get('/pembelian/{purchase}/manager', [PurchaseController::class, 'show'])->name('manager.pembelian.show');
Route::get('/pembelian/{purchase}/edit/manager', [PurchaseController::class, 'edit'])->name('manager.pembelian.edit');
Route::put('/pembelian/{purchase}/manager', [PurchaseController::class, 'update'])->name('manager.pembelian.update');
Route::post('/pembelian/{purchase}/terima/manager', [PurchaseController::class, 'receive'])->name('manager.pembelian.receive');
Route::post('/pembelian/{purchase}/batal/manager', [PurchaseController::class, 'cancel'])->name('manager.pembelian.cancel');

// Sinkronisasi harga Supplier //
Route::post('/supplier/sinkronisasi-harga/manager', [SupplierPriceSyncController::class, 'sync'])->name('manager.supplier.sync');
});