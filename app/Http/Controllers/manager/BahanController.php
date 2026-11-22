<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BahanController extends Controller
{
    private const SATUAN = ['g', 'ml', 'pcs'];

    private const NAMA_FIELD = [
        'nama_bahan' => 'nama bahan',
        'satuan_dasar' => 'satuan',
        'stok' => 'stok awal',
        'stok_minimum' => 'stok minimum',
        'harga_satuan' => 'harga beli',
    ];

    public function index(Request $request)
    {
        $query = Ingredient::query();

        if ($request->filled('search')) {
            $query->where('nama_bahan', 'like', '%' . $request->search . '%');
        }

        $filter = $request->input('filter', 'semua');

        if ($filter === 'aman') {
            $query->where('stok', '>', 0)
                ->whereColumn('stok', '>', 'stok_minimum');
        } elseif ($filter === 'menipis') {
            $query->where('stok', '>', 0)
                ->whereColumn('stok', '<=', 'stok_minimum');
        } elseif ($filter === 'habis') {
            $query->where('stok', '<=', 0);
        }

        $ingredients = $query
            ->orderBy('nama_bahan', 'asc')
            ->paginate(10)
            ->withQueryString();

        $totalBahan = Ingredient::count();

        $stokMenipis = Ingredient::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->count();

        return view('manager.kelola-bahan', compact(
            'ingredients',
            'totalBahan',
            'stokMenipis',
            'filter'
        ));
    }

    public function create()
    {
        return view('manager.tambah-bahan');
    }

    public function store(Request $request)
    {
        $request->merge([
            'nama_bahan' => Str::squish(
                (string) $request->nama_bahan
            )
        ]);

        $data = $request->validate([
            'nama_bahan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ingredients', 'nama_bahan')
            ],

            'satuan_dasar' => [
                'required',
                Rule::in(self::SATUAN)
            ],

            'stok' => [
                'required',
                'numeric',
                'min:0',
                'max:99999'
            ],

            'stok_minimum' => [
                'required',
                'numeric',
                'min:0',
                'max:99999'
            ],

            'harga_satuan' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999'
            ],
        ], [], self::NAMA_FIELD);

        Ingredient::create($data);

        return redirect()
            ->route('manager.kelola-bahan')
            ->with(
                'success',
                "Bahan {$data['nama_bahan']} berhasil ditambahkan."
            );
    }

    public function edit(Ingredient $ingredient)
    {
        return view('manager.tambah-bahan', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $request->merge([
            'nama_bahan' => Str::squish(
                (string) $request->nama_bahan
            )
        ]);

        $data = $request->validate([
            'nama_bahan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ingredients', 'nama_bahan')
                    ->ignore($ingredient->id)
            ],

            'satuan_dasar' => [
                'required',
                Rule::in(self::SATUAN)
            ],

            'stok_minimum' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999'
            ],

            'harga_satuan' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999'
            ],
        ], [], self::NAMA_FIELD);

        if (
            $data['satuan_dasar'] !== $ingredient->satuan_dasar
            && $ingredient->recipes()->exists()
        ) {
            return back()->withInput()->withErrors([
                'satuan_dasar' =>
                    'Satuan tidak bisa diubah karena bahan sedang digunakan di resep.'
            ]);
        }

        $ingredient->update($data);

        return redirect()
            ->route('manager.kelola-bahan')
            ->with(
                'success',
                "Bahan {$ingredient->nama_bahan} berhasil diperbarui."
            );
    }

    public function destroy(Ingredient $ingredient)
    {
        if ($ingredient->recipes()->exists()) {
            return back()->with(
                'error',
                "Bahan {$ingredient->nama_bahan} tidak dapat dihapus karena masih digunakan di resep."
            );
        }

        try {
            $ingredient->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                "Bahan {$ingredient->nama_bahan} tidak bisa dihapus karena masih terhubung dengan data lain."
            );
        }

        return redirect()
            ->route('manager.kelola-bahan')
            ->with('success', 'Bahan berhasil dihapus.');
    }
}
