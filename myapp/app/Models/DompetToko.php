<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DompetToko extends Model
{
    use HasFactory;

    // Explicitly tell Laravel which table this model uses
    protected $table = 'dompet_toko';
    
    // Allow mass assignment for the balance field
    protected $guarded = []; 
}