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
        'satuan_dasar',
        'harga_satuan',
        'nama_bahan',
        'subtotal',
    ];
    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'id_pembelian');
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class, 'id_bahan');
    }
}
