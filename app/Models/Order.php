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
        'jenis_pesanan',
        'metode_pembayaran',
        'status',
        'subtotal',
        'service_charge',
        'pajak',
        'total',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'id_order');
    }

    public function ingredientUsages()
    {
        return $this->hasMany(OrderIngredientUsage::class, 'id_order');
    }
}
