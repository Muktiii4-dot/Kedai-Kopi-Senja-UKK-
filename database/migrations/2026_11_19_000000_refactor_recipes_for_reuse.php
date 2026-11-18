<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('recipes', 'legacy_recipe_items');

        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_resep');
            $table->timestamps();
        });

        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_resep')->constrained('recipes')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('ingredients')->cascadeOnDelete();
            $table->decimal('jumlah_bahan', 8, 2);
            $table->timestamps();
            $table->unique(['id_resep', 'id_bahan']);
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('id_resep')->nullable()->after('id_kategori')
                ->constrained('recipes')->nullOnDelete();
        });

        $legacyItems = DB::table('legacy_recipe_items')->orderBy('id')->get()->groupBy('id_menu');
        $menus = DB::table('menus')->whereIn('id', $legacyItems->keys())->get()->keyBy('id');

        foreach ($legacyItems as $menuId => $items) {
            $menu = $menus->get($menuId);

            if (! $menu) {
                continue;
            }

            $now = now();
            $recipeId = DB::table('recipes')->insertGetId([
                'nama_resep' => 'Resep '.$menu->nama_menu,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('menus')->where('id', $menuId)->update(['id_resep' => $recipeId]);

            foreach ($items as $item) {
                DB::table('recipe_ingredients')->insert([
                    'id_resep' => $recipeId,
                    'id_bahan' => $item->id_bahan,
                    'jumlah_bahan' => $item->jumlah_bahan,
                    'created_at' => $item->created_at ?? $now,
                    'updated_at' => $item->updated_at ?? $now,
                ]);
            }
        }

        Schema::drop('legacy_recipe_items');
    }

    public function down(): void
    {
        $assignments = DB::table('menus')
            ->whereNotNull('id_resep')
            ->get(['id', 'id_resep']);
        $items = DB::table('recipe_ingredients')->get()->groupBy('id_resep');

        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign(['id_resep']);
            $table->dropColumn('id_resep');
        });

        Schema::dropIfExists('recipe_ingredients');
        Schema::drop('recipes');

        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_menu')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('ingredients')->cascadeOnDelete();
            $table->decimal('jumlah_bahan', 8, 2);
            $table->unique(['id_menu', 'id_bahan']);
            $table->timestamps();
        });

        foreach ($assignments as $assignment) {
            foreach ($items->get($assignment->id_resep, collect()) as $item) {
                DB::table('recipes')->insert([
                    'id_menu' => $assignment->id,
                    'id_bahan' => $item->id_bahan,
                    'jumlah_bahan' => $item->jumlah_bahan,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ]);
            }
        }
    }
};
