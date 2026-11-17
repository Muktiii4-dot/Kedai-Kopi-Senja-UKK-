<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Menu;

class RecipeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_menu' => 'required|exists:menus,id',
            'bahan' => 'required|array|min:1',
            'bahan.*.id_bahan' => 'required|exists:ingredients,id',
            'bahan.*.jumlah' => 'required|numeric|gt:0',
        ]);

        $menu = Menu::findOrFail($request->id_menu);

        $data = [];
        foreach ($request->bahan as $row) {
            $data[$row['id_bahan']] = [
                'jumlah_bahan' => $row['jumlah'],
                'nama_resep' => $menu->nama_menu,
            ];
        }

        $menu->ingredients()->sync($data);
        return redirect()->route('manager.kelola-resep')->with('success', 'Resep Disimpa.');
    }
}
