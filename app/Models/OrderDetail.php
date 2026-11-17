<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'id_order',
        'id_menu',
        'nama_menu',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function Order()
    {
        return $this->belongsTo(Order::class, 'id_order');
    }

    public function Menu()
    {
        return $this->belongsTo(menu::class, 'id_menu');
    }
}
