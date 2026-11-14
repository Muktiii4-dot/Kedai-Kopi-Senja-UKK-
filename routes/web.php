<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login/kasir', function () {
    return view('auth.login-kasir');
})->name('login.kasir');

Route::get('/login/manager', function () {
    return view('auth.login-manager');
})->name('login.manager');

Route::middleware(['auth', 'role:kasir'])->group(function () {
    route::get('/kasir', function () {
        return view('kasir.dashboard');
    });
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    route::get('/manager', function () {
        return view('manager.dashboard');
    });
});