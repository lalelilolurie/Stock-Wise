<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $table = 'stock_adjustments';

    protected $fillable = [
        'product_id', 'type', 'quantity', 'unit_price', 'reason'
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
