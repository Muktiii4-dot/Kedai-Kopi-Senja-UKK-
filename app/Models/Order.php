<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'id_pelanggan',
        'id_kasir',
        'nomor_order',
        'nomor_meja',
        'metode_pembayaran',
        'status',
        'subtotal',
        'service_charge',
        'pajak',
        'total',
    ];
}
