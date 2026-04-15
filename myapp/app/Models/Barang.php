<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'barang';
    protected $guarded = [];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // ⭐ ADD THIS RELATIONSHIP
    // Ensure your 'barang' table has an 'id_supplier' column in the database!
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }
}