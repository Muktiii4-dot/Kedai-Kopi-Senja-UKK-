<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = ['nama_resep'];

    public function menus()
    {
        return $this->hasMany(Menu::class, 'id_resep');
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients', 'id_resep', 'id_bahan')
            ->withPivot('jumlah_bahan')
            ->withTimestamps();
    }

    public function hpp(): float
    {
        return (float) $this->ingredients->sum(
            fn (Ingredient $ingredient) => (float) $ingredient->pivot->jumlah_bahan * (float) $ingredient->harga_satuan
        );
    }
}
