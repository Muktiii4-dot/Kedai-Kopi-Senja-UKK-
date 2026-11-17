<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Categori;

class MenuController extends Controller
{
    public function inputPesanan()
    {
        $categories = Categori::orderBy('nama_kategori')->pluck('nama_kategori');

        $menus = Menu::with(['kategori', 'recipes.ingredient'])
        ->where('tersedia', true)
        ->orderby('nama_menu')
        ->gat()
        ->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->nama_menu,
            'price' => (float) $m->harga,
            'category' => $m->kategori?->nama_kategori,
            'habis' => $m->porsiTersedia() < 1,
        ]);

        return view('kasir.input-pesanan', compact('menus', 'categories'));
    }
}
