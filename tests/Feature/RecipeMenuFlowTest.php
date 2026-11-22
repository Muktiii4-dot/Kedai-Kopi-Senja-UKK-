<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Categori;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeMenuFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $manager = User::create([
            'name' => 'Manager Test',
            'email' => 'manager@test.com',
            'password' => 'password123',
            'role' => 'Manager',
        ]);

        $this->actingAs($manager);
    }

    public function test_a_recipe_can_be_shared_by_multiple_menus_and_menu_margin_is_calculated(): void
    {
        $category = Categori::create(['nama_kategori' => 'Kopi']);
        $ingredient = Ingredient::create([
            'nama_bahan' => 'Kopi',
            'satuan_dasar' => 'g',
            'stok' => 1000,
            'stok_minimum' => 100,
            'harga_satuan' => 100,
        ]);
        $recipe = Recipe::create(['nama_resep' => 'Kopi Dasar']);
        $recipe->ingredients()->attach($ingredient->id, ['jumlah_bahan' => 20]);

        $this->get(route('manager.tambah-menu'))
            ->assertOk()
            ->assertSee('HPP per porsi')
            ->assertDontSee('name="tersedia"');
        $this->get(route('manager.tambah-resep'))
            ->assertOk()
            ->assertSee('Pilih Bahan')
            ->assertSee('Takaran Setiap Bahan')
            ->assertSee('tombol-bahan');

        foreach (['Kopi Susu', 'Kopi Gula Aren'] as $name) {
            $this->post(route('manager.menu.store'), [
                'id_resep' => $recipe->id,
                'id_kategori' => $category->id,
                'nama_menu' => $name,
                'harga' => 5000,
                'tersedia' => 0,
            ])->assertRedirect(route('manager.kelola-menu'));
        }

        $menus = Menu::all();
        $this->assertCount(2, $menus);
        $this->assertTrue($menus->every(fn (Menu $menu) => (int) $menu->id_resep === $recipe->id));
        $this->assertTrue($menus->every(fn (Menu $menu) => (bool) $menu->tersedia));
        $this->assertEquals(2000, $menus->first()->hpp());

        $this->get(route('manager.kelola-menu'))
            ->assertOk()
            ->assertSee('HPP: Rp2.000')
            ->assertSee('Margin: Rp3.000');

        $menu = $menus->first();
        $this->patch(route('manager.menu.toggle', $menu))->assertRedirect();
        $this->assertFalse((bool) $menu->fresh()->tersedia);
    }

    public function test_recipe_can_be_created_with_multiple_ingredients_and_quantities(): void
    {
        $coffee = Ingredient::create([
            'nama_bahan' => 'Kopi',
            'satuan_dasar' => 'g',
            'stok' => 1000,
            'stok_minimum' => 100,
            'harga_satuan' => 100,
        ]);
        $milk = Ingredient::create([
            'nama_bahan' => 'Susu',
            'satuan_dasar' => 'ml',
            'stok' => 1000,
            'stok_minimum' => 100,
            'harga_satuan' => 50,
        ]);

        $this->post(route('manager.resep.store'), [
            'nama_resep' => 'Kopi Susu',
            'bahan' => [
                $coffee->id => ['id_bahan' => $coffee->id, 'jumlah' => 20],
                $milk->id => ['id_bahan' => $milk->id, 'jumlah' => 100],
            ],
        ])->assertRedirect(route('manager.kelola-resep'));

        $recipe = Recipe::with('ingredients')->sole();
        $this->assertCount(2, $recipe->ingredients);
        $this->assertEquals(7000, $recipe->hpp());
    }
}
