<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    route::get('/kasir', function () {
        return view('kasir.dashboaard');
    });
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    route::get('/manager', function () {
        return view('manager.dashboard');
    });
});