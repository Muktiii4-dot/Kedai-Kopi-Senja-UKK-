<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderIngredientUsage extends Model
{
    protected $fillable = [
        'id_order',
        'id_bahan',
        'nama_bahan',
        'jumlah',
        'satuan_dasar',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order');
    }
}
