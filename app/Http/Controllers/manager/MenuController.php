<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Categori;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    private const NAMA_FIELD = [
        'id_kategori' => 'kategori',
        'nama_menu'   => 'nama menu',
        'harga'       => 'harga',
        'tersedia'    => 'status',
        'deskripsi'   => 'deskripsi',
    ];

    public function index()
    {
        $menus      = Menu::with(['kategori', 'recipes.ingredient'])->orderBy('nama_menu')->get();
        $categories = Categori::orderBy('nama_kategori')->get();

        return view('manager.kelola-menu', compact('menus', 'categories'));
    }

    public function create()
    {
        $categories = Categori::orderBy('nama_kategori')->get();

        return view('manager.tambah-menu', compact('categories'));
    }

    public function store(Request $request)
    {
        $data         = $this->validasi($request);
        $data['slug'] = $this->buatSlug($data['nama_menu']);

        Menu::create($data);

        return redirect()->route('manager.kelola-menu')
            ->with('success', "Menu {$data['nama_menu']} berhasil ditambahkan. Lanjutkan dengan mengisi resepnya.");
    }

    public function edit(Menu $menu)
    {
        $categories = Categori::orderBy('nama_kategori')->get();

        return view('manager.tambah-menu', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validasi($request, $menu);

        // slug hanya dibuat ulang kalau nama berubah
        if ($data['nama_menu'] !== $menu->nama_menu) {
            $data['slug'] = $this->buatSlug($data['nama_menu'], $menu->id);
        }

        $menu->update($data);

        return redirect()->route('manager.kelola-menu')
            ->with('success', "Menu {$menu->nama_menu} berhasil diperbarui.");
    }

    // aktif <-> nonaktif (status "Habis" tidak diatur di sini, otomatis dari stok)
    public function toggle(Menu $menu)
    {
        $menu->update(['tersedia' => ! $menu->tersedia]);

        return back()->with('success', "Menu {$menu->nama_menu} sekarang " . ($menu->tersedia ? 'aktif' : 'nonaktif') . '.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->orderDetails()->exists()) {
            return back()->with('error',
                "Menu {$menu->nama_menu} sudah pernah dipesan sehingga tidak bisa dihapus. Nonaktifkan saja agar tidak tampil di kasir.");
        }

        DB::transaction(function () use ($menu) {
            $menu->recipes()->delete();   // resep milik menu ini ikut dihapus
            $menu->delete();
        });

        return redirect()->route('manager.kelola-menu')->with('success', 'Menu berhasil dihapus.');
    }

    private function validasi(Request $request, ?Menu $menu = null): array
    {
        $request->merge(['nama_menu' => Str::squish((string) $request->nama_menu)]);

        return $request->validate([
            'id_kategori' => ['required', 'exists:categories,id'],
            'nama_menu'   => ['required', 'string', 'max:100',
                                Rule::unique('menus', 'nama_menu')->ignore($menu?->id)],
            'harga'       => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'tersedia'    => ['required', 'boolean'],
            'deskripsi'   => ['nullable', 'string', 'max:500'],
        ], [], self::NAMA_FIELD);
    }

    // "Es Kopi Susu" -> es-kopi-susu; kalau sudah dipakai -> es-kopi-susu-2, dst.
    private function buatSlug(string $nama, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($nama) ?: 'menu';
        $slug  = $dasar;
        $i     = 2;

        while (Menu::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}