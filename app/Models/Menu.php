<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'id_kategori',
        'id_resep',
        'kode_menu',
        'nama_menu',
        'slug',
        'deskripsi',
        'harga',
        'tersedia',
    ];

    public function kategori()
    {
        return $this->belongsTo(Categori::class, 'id_kategori');
    }

    public function recipe()
    {
        return $this->belongsTo(Recipe::class, 'id_resep');
    }

    public function porsiTersedia()
    {
        if (! $this->recipe || $this->recipe->ingredients->isEmpty()) {
            return 0;
        }

        return (int) $this->recipe->ingredients->map(
            fn (Ingredient $ingredient) => $ingredient->pivot->jumlah_bahan > 0
                ? floor($ingredient->stok / $ingredient->pivot->jumlah_bahan)
                : PHP_INT_MAX
        )->min();
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'id_menu');
    }

    public function hpp()
    {
        return $this->recipe?->hpp() ?? 0.0;
    }
}