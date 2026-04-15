<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaPenjualan extends Model
{
    use HasFactory;

    protected $table = 'nota_penjualan';
    protected $guarded = [];

    // ⭐ This was missing and caused the error
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    // This is used for 'details.barang' in your controller
    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_nota_penjualan');
    }
}