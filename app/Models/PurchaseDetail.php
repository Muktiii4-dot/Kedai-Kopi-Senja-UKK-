<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    protected $fillable = [
        'id_pembelian',
        'id_bahan',
        'jumlah',
        'jumlah_diterima',
        'satuan_dasar',
        'harga_satuan',
        'nama_bahan',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'decimal:3',
        'jumlah_diterima' => 'decimal:3',
        'harga_satuan' => 'decimal:4',
        'subtotal' => 'decimal:2',
    ];

    public function purchase()
    {
        return $this->belongsTo(
            Purchase::class,
            'id_pembelian'
        );
    }

    public function ingredient()
    {
        return $this->belongsTo(
            Ingredient::class,
            'id_bahan'
        );
    }

    public function stockMovement()
    {
        return $this->hasOne(
            StockMovement::class,
            'id_purchase_detail'
        );
    }
}
