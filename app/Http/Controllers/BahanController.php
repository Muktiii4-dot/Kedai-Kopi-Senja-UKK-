<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::latest()->paginate(10);
        return view('manager.kelola-bahan', compact('ingredients'));
    }

    // Create: Menampilkan form tambah data
    public function create()
    {
        return view('bahan.create');
    }

    // Store: Menyimpan data baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        Ingredient::create($validated);

        return redirect()->route('manager.kelola-bahan')->with('success', 'Data berhasil ditambahkan.');
    }

    // Edit: Menampilkan form edit data
    public function edit(Ingredient $ingredients)
    {
        return view('bahan.edit', compact('ingredients'));
    }

    // Update: Memperbarui data di database
    public function update(Request $request, Ingredient $ingredients)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $ingredients->update($validated);

        return redirect()->route('manager.kelola-bahan')->with('success', 'Data berhasil diperbarui.');
    }
}
