<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $fillable = ['nama', 'satuan', 'stok', 'stok_minimum', 'harga_satuan'];
}
