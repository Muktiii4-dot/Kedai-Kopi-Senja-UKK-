<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Models\Categori;
use App\Models\Menu;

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

Route::get('/laporan/manager', function () {
    if (Auth::user()->role === 'manager') {
        abort(403, 'Halaman ini hanya untuk manager');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('manager.laporan', compact('menus', 'categories'));
})->middleware('auth')->name('manager.laporan');

Route::get('/kelola-bahan/manager', function () {
    if (Auth::user()->role === 'manager') {
        abort(403, 'Halaman ini hanya untuk manager');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('manager.kelola-bahan', compact('menus', 'categories'));
})->middleware('auth')->name('manager.kelola-bahan');

Route::get('/kelola-menu/manager', function () {
    if (Auth::user()->role === 'manager') {
        abort(403, 'Halaman ini hanya untuk manager');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('manager.kelola-menu', compact('menus', 'categories'));
})->middleware('auth')->name('manager.kelola-menu');

Route::get('/kelola-resep/manager', function () {
    if (Auth::user()->role === 'manager') {
        abort(403, 'Halaman ini hanya untuk manager');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('manager.kelola-resep', compact('menus', 'categories'));
})->middleware('auth')->name('manager.kelola-resep');

Route::get('/pengaturan/manager', function () {
    if (Auth::user()->role === 'manager') {
        abort(403, 'Halaman ini hanya untuk manager');
    }

    $menus = Menu::all();
    $categories = Categori::all();

    return view('manager.pengaturan', compact('menus', 'categories'));
})->middleware('auth')->name('manager.pengaturan');