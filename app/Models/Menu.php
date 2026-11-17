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

    public function kategori()
    {
        return $this->belongsTo(Categori::class, 'id_kategori');
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'id_menu');
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recipes', 'id_menu', 'id_bahan')
        ->withPivot('jumlah_bahan', 'nama_resep')->withTimestamps();
    }
}
