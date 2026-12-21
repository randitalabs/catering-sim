<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['user_id', 'pelanggan_id', 'tanggal', 'status', 'total', 'total_hpp', 'margin'];

    protected $casts = ['tanggal' => 'date'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
