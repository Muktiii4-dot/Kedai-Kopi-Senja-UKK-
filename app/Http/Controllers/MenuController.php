<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Categori;

class MenuController extends Controller
{
    public function inputPesanan()
    {
        $categories = Categori::orderBy('nama_kategori')
        ->pluck('nama_kategori');

        $menus = Menu::query()
        ->leftJoin('categories', 'menus.id_kategori', '=', 'categories.id')
        ->where('menus.tersedia', true)->select('menus.id', 'menus.nama_menu', 'menus.harga', 'menus.id_kategori', 'categories.nama_kategori')
        ->orderBy('menus.nama_menu')->get()
        ->map(function ($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->nama_menu,
                'price' => (float) $menu->harga,
                'category' => $menu->nama_kategori,
            ];
        });

        return view('kasir.input-pesanan', compact('menus', 'categories'));
    }
}
