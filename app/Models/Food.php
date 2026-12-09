<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'food';

    protected $fillable = [
        'gambar',
        'nama',
        'kategori',
        'harga',
        'stok',
    ];
}