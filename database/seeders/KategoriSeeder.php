<?php

namespace Database\Seeders;

use App\Models\Categori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Minuman', 'Makanan'] as $nama) {
            Categori::updateOrCreate(['nama_kategori' => $nama]);
        }
    }
}
