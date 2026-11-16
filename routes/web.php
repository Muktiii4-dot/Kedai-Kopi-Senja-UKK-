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

Route::post('/logout', [UserController::class, 'logout'])
    ->name('logout');

Route::get('/input-pesanan/kasir', function () {
    if (Auth::user()->role === 'kasir') {
        abort(403, 'Halaman ini hanya untuk kasir');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('kasir.input-pesanan', compact('menus', 'categories'));
})->middleware('auth')->name('kasir.input-pesanan');

Route::get('/list-pesanan/kasir', function () {
    if (Auth::user()->role === 'kasir') {
        abort(403, 'Halaman ini hanya untuk kasir');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('kasir.list-pesanan', compact('menus', 'categories'));
})->middleware('auth')->name('kasir.list-pesanan');

Route::get('/pengaturan/kasir', function () {
    if (Auth::user()->role === 'kasir') {
        abort(403, 'Halaman ini hanya untuk kasir');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('kasir.pengaturan', compact('menus', 'categories'));
})->middleware('auth')->name('kasir.pengaturan');

Route::get('/reset-password/kasir', function () {
    if (Auth::user()->role === 'kasir') {
        abort(403, 'Halaman ini hanya untuk kasir');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('kasir.reset-password', compact('menus', 'categories'));
})->middleware('auth')->name('kasir.reset-password');

Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager')
    ->group(function () {
        Route::resource('bahan', BahanController::class);
});