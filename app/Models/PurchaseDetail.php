<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'id_pembelian',
        'id_bahan',
        'jumlah',
        'subtotal',
    ];
}
