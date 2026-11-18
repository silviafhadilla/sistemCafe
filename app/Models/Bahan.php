<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_bahan',
        'nama_bahan',
        'stok',
        'satuan',
        'batas_minimum',
        'harga',
        'diperbarui',
    ];

    public function stokMasuks()
    {
        return $this->hasMany(StokMasuk::class, 'bahan_id');
    }
}
