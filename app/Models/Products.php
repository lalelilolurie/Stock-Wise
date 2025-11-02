<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'productname',
        'stock',
        'description',
        'supplier',
        'date',
    ];
}
