<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // <-- 1. Add this import

class KartuStok extends Model
{
    use HasFactory;
    
    // Connects to the 'kartu_stok' table in your database
    protected $table = 'kartu_stok'; 
    
    // Allows mass assignment
    protected $guarded = [];

    // Relationship: Each history row belongs to one Item (Barang)
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
    
    // ⭐ 2. ADD THE MISSING USER RELATIONSHIP ⭐
    public function user()
    {
        // ASSUMPTION: The foreign key in the 'kartu_stok' table is 'id_user'
        // and it links to the 'id' column in the 'users' table.
        return $this->belongsTo(User::class, 'id_user');
    }
}