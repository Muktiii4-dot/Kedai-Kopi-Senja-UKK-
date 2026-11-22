<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ResepController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with(['ingredients', 'menus'])
            ->withCount('menus')
            ->orderBy('nama_resep')
            ->paginate(10)
            ->withQueryString();

        return view('manager.kelola-resep', compact('recipes'));
    }

    public function create()
    {
        $recipe = null;
        $ingredients = Ingredient::orderBy('nama_bahan')->get();
        $ingredientOptions = $this->ingredientOptions($ingredients);
        $selectedIngredients = [];

        return view('manager.tambah-resep', compact('recipe', 'ingredients', 'ingredientOptions', 'selectedIngredients'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRecipe($request);

        DB::transaction(function () use ($data) {
            $recipe = Recipe::create(['nama_resep' => $data['nama_resep']]);
            $recipe->ingredients()->sync($this->ingredientsForSync($data['bahan']));
        });

        return redirect()->route('manager.kelola-resep')->with('success', "Resep {$data['nama_resep']} berhasil ditambahkan.");
    }

    public function edit(Recipe $recipe)
    {
        $recipe->load('ingredients');
        $ingredients = Ingredient::orderBy('nama_bahan')->get();
        $ingredientOptions = $this->ingredientOptions($ingredients);
        $selectedIngredients = $recipe->ingredients->mapWithKeys(
            fn (Ingredient $ingredient) => [$ingredient->id => (float) $ingredient->pivot->jumlah_bahan]
        )->all();

        return view('manager.tambah-resep', compact('recipe', 'ingredients', 'ingredientOptions', 'selectedIngredients'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $data = $this->validateRecipe($request, $recipe);

        DB::transaction(function () use ($data, $recipe) {
            $recipe->update(['nama_resep' => $data['nama_resep']]);
            $recipe->ingredients()->sync($this->ingredientsForSync($data['bahan']));
        });

        return redirect()->route('manager.kelola-resep')->with('success', "Resep {$recipe->nama_resep} berhasil diperbarui.");
    }

    public function destroy(Recipe $recipe)
    {
        if ($recipe->menus()->exists()) {
            return back()->with('error', "Resep {$recipe->nama_resep} masih digunakan menu dan tidak dapat dihapus.");
        }

        $recipe->delete();

        return redirect()->route('manager.kelola-resep')->with('success', "Resep {$recipe->nama_resep} berhasil dihapus.");
    }

    private function validateRecipe(Request $request, ?Recipe $recipe = null): array
    {
        return $request->validate([
            'nama_resep' => ['required', 'string', 'max:100', Rule::unique('recipes', 'nama_resep')->ignore($recipe?->id)],
            'bahan' => ['required', 'array', 'min:1'],
            'bahan.*.id_bahan' => ['required', 'distinct', 'exists:ingredients,id'],
            'bahan.*.jumlah' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
        ], [
            'bahan.required' => 'Tambahkan minimal satu bahan.',
            'bahan.min' => 'Tambahkan minimal satu bahan.',
            'bahan.*.id_bahan.required' => 'Pilih bahan pada setiap baris.',
            'bahan.*.id_bahan.distinct' => 'Satu bahan tidak boleh dipakai dua kali dalam satu resep.',
            'bahan.*.jumlah.required' => 'Isi takaran pada setiap baris.',
            'bahan.*.jumlah.gt' => 'Takaran harus lebih dari 0.',
        ]);
    }

    private function ingredientsForSync(array $rows): array
    {
        $data = [];
        foreach ($rows as $row) {
            $data[$row['id_bahan']] = [
                'jumlah_bahan' => $row['jumlah'],
            ];
        }

        return $data;
    }

    private function ingredientOptions(Collection $ingredients): SupportCollection
    {
        return $ingredients->map(fn (Ingredient $ingredient) => [
            'id' => $ingredient->id,
            'name' => $ingredient->nama_bahan,
            'unit' => $ingredient->satuan_dasar,
        ])->values();
    }
}
