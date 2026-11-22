<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'id_bahan',
        'id_pembelian',
        'id_purchase_detail',
        'tipe',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'satuan_dasar',
        'catatan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:3',
        'stok_sebelum' => 'decimal:3',
        'stok_sesudah' => 'decimal:3',
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class, 'id_bahan');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'id_pembelian');
    }

    public function purchaseDetail()
    {
        return $this->belongsTo(
            PurchaseDetail::class,
            'id_purchase_detail'
        );
    }
}
