<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categori extends Model
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'nama_kategori',
    ];

    protected $table = 'categories';
}
