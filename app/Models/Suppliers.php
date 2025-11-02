<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suppliers extends Model
{
    protected $fillable = ['suppliername'];

    public function products()
    {
        return $this->hasMany(Products::class, 'supplier_id');
    }
}
