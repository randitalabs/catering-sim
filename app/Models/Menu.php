<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga_jual'];

    public function reseps()
    {
        return $this->hasMany(Resep::class);
    }
    public function getHppAttribute()
{
    return $this->reseps->sum(fn ($r) => $r->jumlah * $r->bahan->harga_satuan);
}
}