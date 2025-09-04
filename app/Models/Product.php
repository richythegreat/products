<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Mass-assignable lauki
    protected $fillable = ['name', 'description', 'price', 'status'];

    // Noderīgi tipējumi
    protected $casts = [
        'price' => 'decimal:2',
    ];
}
