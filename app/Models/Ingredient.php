<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'nama_bahan',
        'satuan_dasar',
        'stok',
        'stok_minimum',
        'harga_satuan',
        'harga_supplier_terakhir_update',
    ];

    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'id_bahan');
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'recipes', 'id_bahan', 'id_menu')
        ->withpivot('jumlah_bahan', 'nama_resep')->withTimestamps();
    }
}
