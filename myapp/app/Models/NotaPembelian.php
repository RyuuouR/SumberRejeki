<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaPembelian extends Model
{
    use HasFactory;

    protected $table = 'nota_pembelian';
    protected $guarded = [];

    // ⭐ This connects the Invoice to the Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    // This connects the Invoice to its Items (Details)
    public function details()
    {
        return $this->hasMany(DetailPembelian::class, 'id_nota_pembelian');
    }
}