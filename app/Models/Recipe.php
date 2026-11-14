<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'id_menu',
        'id_bahan',
        'jumlah_bahan',
        'nama_resep',
    ];
}
