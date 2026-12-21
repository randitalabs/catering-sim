<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $fillable = ['bahan_id', 'tanggal', 'jumlah', 'harga_satuan', 'keterangan'];

    protected $casts = ['tanggal' => 'date'];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class);
    }
}