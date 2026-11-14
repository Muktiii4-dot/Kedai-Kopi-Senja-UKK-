<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'id_kategori',
        'nama_menu',
        'slug',
        'deskripsi',
        'harga',
        'tersedia',
    ];
}
