<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'nama_bahan',
        'kode_supplier',
        'satuan_dasar',
        'stok',
        'stok_minimum',
        'harga_satuan',
        'harga_supplier_terakhir_update',
    ];

    protected $casts = [
        'stok' => 'decimal:3',
        'stok_minimum' => 'decimal:3',
        'harga_satuan' => 'decimal:4',
        'harga_supplier_terakhir_update' => 'date',
    ];

    public function recipes()
    {
        return $this->belongsToMany(
            Recipe::class,
            'recipe_ingredients',
            'id_bahan',
            'id_resep'
        )
            ->withPivot('jumlah_bahan')
            ->withTimestamps();
    }

    public function orderUsages()
    {
        return $this->hasMany(
            OrderIngredientUsage::class,
            'id_bahan'
        );
    }

    public function purchaseDetails()
    {
        return $this->hasMany(
            PurchaseDetail::class,
            'id_bahan'
        );
    }

    public function stockMovements()
    {
        return $this->hasMany(
            StockMovement::class,
            'id_bahan'
        );
    }
}