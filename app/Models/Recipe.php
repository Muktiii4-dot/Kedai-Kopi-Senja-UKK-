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

    public function Menu()
    {
        return $this->belongsTo(menu::class, 'id_menu');
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class, 'id_bahan');
    }
}
