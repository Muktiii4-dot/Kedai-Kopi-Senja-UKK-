<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login/kasir', [LoginController::class, 'showKasirLoginForm'])->name('login.kasir');
Route::post('/login/kasir', [LoginController::class, 'loginKasir'])->name('login.kasir.prosess');

Route::get('/login/manager', [LoginController::class, 'showManagerLoginForm'])->name('login.manager');
Route::post('/login/manager', [LoginController::class, 'loginManager'])->name('login.manager.prosess');

Route::post('/login/proses', [LoginController::class, 'prosesLogin'])->name('login.proses');

Route::middleware(['auth'])->group(function () {
    Route::get('kasir/dashboard', function () {
        return view('kasir.dashboard-kasir');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('manager/dashboard', function () {
        return view('manager.dashboard-manager');
    });
});