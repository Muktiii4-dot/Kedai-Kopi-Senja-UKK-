<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::withCount('recipes')->orderBy('nama_menu')->get();

        $menuDipilih = $request->filled('menu')
            ? Menu::with('recipes.ingredient')->find($request->menu)
            : null;

        $hpp = $menuDipilih
            ? $menuDipilih->recipes->sum(fn ($r) => (float) $r->jumlah_bahan * (float) $r->ingredient->harga_satuan)
            : 0;

        $margin        = $menuDipilih ? (float) $menuDipilih->harga - $hpp : 0;
        $persenMargin  = ($menuDipilih && $menuDipilih->harga > 0)
            ? round($margin / (float) $menuDipilih->harga * 100, 1)
            : 0;

        return view('manager.kelola-resep',
            compact('menus', 'menuDipilih', 'hpp', 'margin', 'persenMargin'));
    }

    public function create(Request $request)
    {
        $menu = $request->filled('menu')
            ? Menu::with('recipes')->findOrFail($request->menu)
            : null;

        $menusTanpaResep = $menu ? collect() : Menu::doesntHave('recipes')->orderBy('nama_menu')->get();

        $bahanOpsi = Ingredient::orderBy('nama_bahan')->get()
            ->map(fn ($b) => ['id' => $b->id, 'nama' => $b->nama_bahan, 'satuan' => $b->satuan_dasar])
            ->values();

        $barisAwal = $menu
            ? $menu->recipes->map(fn ($r) => ['id_bahan' => $r->id_bahan, 'jumlah' => (float) $r->jumlah_bahan])->values()
            : collect();

        return view('manager.tambah-resep', compact('menu', 'menusTanpaResep', 'bahanOpsi', 'barisAwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_menu'          => ['required', 'exists:menus,id'],
            'bahan'            => ['required', 'array', 'min:1'],
            'bahan.*.id_bahan' => ['required', 'distinct', 'exists:ingredients,id'],
            'bahan.*.jumlah'   => ['required', 'numeric', 'gt:0', 'max:99999999'],
        ], [
            'bahan.required'            => 'Tambahkan minimal satu bahan.',
            'bahan.min'                 => 'Tambahkan minimal satu bahan.',
            'bahan.*.id_bahan.required' => 'Pilih bahan pada setiap baris.',
            'bahan.*.id_bahan.distinct' => 'Satu bahan tidak boleh dipakai dua kali dalam satu resep.',
            'bahan.*.jumlah.required'   => 'Isi takaran pada setiap baris.',
            'bahan.*.jumlah.gt'         => 'Takaran harus lebih dari 0.',
        ]);

        $menu = Menu::findOrFail($request->id_menu);

        $data = [];
        foreach ($request->bahan as $row) {
            $data[$row['id_bahan']] = [
                'jumlah_bahan' => $row['jumlah'],
                'nama_resep'   => $menu->nama_menu,
            ];
        }

        $menu->ingredients()->sync($data);

        return redirect()->route('manager.kelola-resep', ['menu' => $menu->id])
            ->with('success', "Resep {$menu->nama_menu} berhasil disimpan.");
    }

    public function destroy(Recipe $recipe)
    {
        $idMenu = $recipe->id_menu;
        $nama   = $recipe->ingredient?->nama_bahan ?? 'Bahan';

        $recipe->delete();

        return redirect()->route('manager.kelola-resep', ['menu' => $idMenu])
            ->with('success', "{$nama} dihapus dari resep.");
    }
}