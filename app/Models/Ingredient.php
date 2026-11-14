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
}
