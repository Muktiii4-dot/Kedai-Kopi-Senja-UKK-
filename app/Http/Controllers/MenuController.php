<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use App\Models\Menu;

class MenuController extends Controller
{
    public function inputPesanan()
    {
        $categories = Categori::orderBy('nama_kategori')->pluck('nama_kategori');

        $menus = Menu::with(['kategori', 'recipe.ingredients'])
            ->where('tersedia', true)
            ->orderby('nama_menu')
            ->get()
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
