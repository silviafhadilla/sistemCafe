<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_menu', 
        'harga', 
        'kategori',
        'resep', 
        'status', 
        'hpp', 
        'margin'
    ];

    public function reseps()
    {
        return $this->hasMany(Resep::class, 'menu_id');
    }
}