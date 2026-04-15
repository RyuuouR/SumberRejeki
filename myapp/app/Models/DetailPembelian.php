<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    use HasFactory;
    protected $table = 'detail_pembelian';
    protected $guarded = [];

    // ⭐ ADD THIS: Link detail to the Item (Barang)
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}