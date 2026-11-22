<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Categori;
use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function bahan(Request $request)
    {
        $request->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120']
        ]);

        $rows = $this->rows($request->file('csv'));
        $created = 0;
        $skipped = 0;
        $errors = [];

        DB::transaction(function () use ($rows, &$created, &$skipped, &$errors) {
            foreach ($rows as $i => $row) {
                $name = $this->get($row, [
                    'nama_bahan', 'nama bahan', 'bahan', 'ingredient', 'name'
                ]);

                $unit = strtolower(trim($this->get($row, [
                    'satuan', 'satuan_dasar', 'unit'
                ])));

                $qty = $this->number($this->get($row, [
                    'stok', 'stock', 'jumlah', 'stok_awal'
                ]), 0);

                $price = $this->number($this->get($row, [
                    'harga', 'harga_satuan', 'harga_beli', 'price'
                ]), 0);

                $minimum = $this->number($this->get($row, [
                    'stok_minimum', 'minimum_stock', 'min_stock'
                ]), 0);

                if (
                    !$name ||
                    $price <= 0 ||
                    !in_array($unit, ['kg', 'g', 'liter', 'l', 'ml', 'pcs'])
                ) {
                    $errors[] = 'Baris '.($i+2).': nama, satuan, atau harga tidak valid.';
                    $skipped++;
                    continue;
                }

                $factor = match ($unit) {
                    'kg' => 1000,
                    'liter', 'l' => 1000,
                    default => 1
                };

                $base = match ($unit) {
                    'kg', 'g' => 'g',
                    'liter', 'l', 'ml' => 'ml',
                    default => 'pcs'
                };

                $qty *= $factor;
                $minimum *= $factor;
                $price /= $factor;

                if (
                    Ingredient::whereRaw(
                        'LOWER(TRIM(nama_bahan)) = ?',
                        [mb_strtolower(trim($name))]
                    )->exists()
                ) {
                    $skipped++;
                    $errors[] = 'Baris '.($i+2).': bahan "'.$name.'" sudah ada, dilewati.';
                    continue;
                }

                Ingredient::create([
                    'nama_bahan' => Str::squish($name),
                    'satuan_dasar' => $base,
                    'stok' => $qty,
                    'stok_minimum' => $minimum,
                    'harga_satuan' => $price
                ]);

                $created++;
            }
        });

        return back()->with('import_report', [
            'title' => 'Import Bahan',
            'created' => $created,
            'skipped' => $skipped,
            'errors' => $errors
        ]);
    }

    public function menu(Request $request)
    {
        $request->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120']
        ]);

        $rows = $this->rows($request->file('csv'));
        $created = 0;
        $skipped = 0;
        $errors = [];

        DB::transaction(function () use ($rows, &$created, &$skipped, &$errors) {
            foreach ($rows as $i => $row) {
                $name = $this->get($row, [
                    'nama_menu', 'nama menu', 'menu', 'name'
                ]);

                $categoryName = $this->get($row, [
                    'kategori', 'nama_kategori', 'category'
                ]);

                $price = $this->number($this->get($row, [
                    'harga', 'harga_jual', 'price'
                ]), 0);

                $desc = $this->get($row, [
                    'deskripsi', 'description'
                ]);

                if (!$name || $price <= 0 || !$categoryName) {
                    $skipped++;
                    $errors[] = 'Baris '.($i+2).': nama menu, kategori, atau harga tidak valid.';
                    continue;
                }

                if (
                    Menu::whereRaw(
                        'LOWER(TRIM(nama_menu)) = ?',
                        [mb_strtolower(trim($name))]
                    )->exists()
                ) {
                    $skipped++;
                    $errors[] = 'Baris '.($i+2).': menu "'.$name.'" sudah ada.';
                    continue;
                }

                $category = Categori::firstOrCreate([
                    'nama_kategori' => Str::squish($categoryName)
                ]);

                $slug = Str::slug($name);
                $base = $slug;
                $n = 2;

                while (Menu::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$n++;
                }

                Menu::create([
                    'id_kategori' => $category->id,
                    'nama_menu' => Str::squish($name),
                    'slug' => $slug,
                    'deskripsi' => $desc,
                    'harga' => $price,
                    'tersedia' => true
                ]);

                $created++;
            }
        });

        return back()->with('import_report', [
            'title' => 'Import Menu',
            'created' => $created,
            'skipped' => $skipped,
            'errors' => $errors
        ]);
    }

    public function resep(Request $request)
    {
        $request->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120']
        ]);

        $rows = $this->rows($request->file('csv'));
        $created = 0;
        $skipped = 0;
        $errors = [];

        DB::transaction(function () use ($rows, &$created, &$skipped, &$errors) {
            foreach ($rows as $i => $row) {
                $menuName = $this->get($row, [
                    'nama_menu', 'menu', 'menu_name'
                ]);

                $ingredientName = $this->get($row, [
                    'nama_bahan', 'bahan', 'ingredient'
                ]);

                $amount = $this->number($this->get($row, [
                    'jumlah_bahan', 'jumlah', 'takaran', 'quantity'
                ]), 0);

                $menu = Menu::whereRaw(
                    'LOWER(TRIM(nama_menu)) = ?',
                    [mb_strtolower(trim($menuName))]
                )->first();

                $ingredient = Ingredient::whereRaw(
                    'LOWER(TRIM(nama_bahan)) = ?',
                    [mb_strtolower(trim($ingredientName))]
                )->first();

                if (!$ingredient && $ingredientName !== '') {
                    $ingredient = $this->fuzzyIngredient($ingredientName);
                }

                if (!$menu || !$ingredient || $amount <= 0) {
                    $skipped++;
                    $errors[] = 'Baris '.($i+2).': menu/bahan tidak ditemukan atau jumlah tidak valid (baris dilewati).';
                    continue;
                }

                if (!$menu->id_resep) {
                    $recipe = Recipe::create([
                        'nama_resep' => 'Resep '.$menu->nama_menu
                    ]);

                    $menu->update([
                        'id_resep' => $recipe->id
                    ]);
                } else {
                    $recipe = Recipe::find($menu->id_resep);
                }

                if (
                    $recipe->ingredients()
                        ->where('ingredients.id', $ingredient->id)
                        ->exists()
                ) {
                    $skipped++;
                    $errors[] = 'Baris '.($i+2).': bahan sudah terdaftar pada resep menu, dilewati.';
                    continue;
                }

                $recipe->ingredients()->attach($ingredient->id, [
                    'jumlah_bahan' => $amount
                ]);

                $created++;
            }
        });

        return back()->with('import_report', [
            'title' => 'Import Resep',
            'created' => $created,
            'skipped' => $skipped,
            'errors' => $errors
        ]);
    }

    private function fuzzyIngredient(string $name): ?Ingredient
    {
        $normalized = mb_strtolower(Str::squish($name));

        $best = null;
        $bestScore = 0;
        $secondScore = 0;

        foreach (Ingredient::all() as $candidate) {
            $target = mb_strtolower(Str::squish(
                $candidate->nama_bahan
            ));

            similar_text($normalized, $target, $score);

            if ($score > $bestScore) {
                $secondScore = $bestScore;
                $bestScore = $score;
                $best = $candidate;
            } elseif ($score > $secondScore) {
                $secondScore = $score;
            }
        }

        return $bestScore >= 82 &&
            ($bestScore - $secondScore) >= 5
            ? $best
            : null;
    }

    private function rows($file): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);

        if (!$header) {
            fclose($handle);
            return [];
        }

        $header = array_map(
            fn($v) => strtolower(trim(
                preg_replace('/^\xEF\xBB\xBF/', '', (string)$v)
            )),
            $header
        );

        $rows = [];

        while (($line = fgetcsv($handle)) !== false) {
            if (
                count(array_filter(
                    $line,
                    fn($v) => trim((string)$v) !== ''
                )) === 0
            ) {
                continue;
            }

            $line = array_pad($line, count($header), '');

            $rows[] = array_combine(
                $header,
                array_slice($line, 0, count($header))
            );
        }

        fclose($handle);

        return $rows;
    }

    private function get(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            $key = strtolower($key);

            if (
                isset($row[$key]) &&
                trim((string)$row[$key]) !== ''
            ) {
                return trim((string)$row[$key]);
            }
        }

        return '';
    }

    private function number(string $value, float $default): float
    {
        $value = trim(str_replace(
            ['Rp', 'rp', ' '],
            '',
            $value
        ));

        if ($value === '') {
            return $default;
        }

        if (
            str_contains($value, ',') &&
            !str_contains($value, '.')
        ) {
            $value = str_replace(',', '.', $value);
        } else {
            $value = str_replace(',', '', $value);
        }

        return is_numeric($value)
            ? (float)$value
            : $default;
    }
}