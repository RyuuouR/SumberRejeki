<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. Import SoftDeletes

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes; // 2. Add Trait

    protected $table = 'users'; 

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    // 3. Cast deleted_at to datetime (Optional but good practice)
    protected $casts = [
        'deleted_at' => 'datetime',
    ];
}