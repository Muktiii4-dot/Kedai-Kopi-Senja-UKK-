<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'id_manager',
        'tanggal_pembelian',
        'total_pembelian',
        'catatan',
    ];
}
