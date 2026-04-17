<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['product_id', 'customer_name', 'quantity', 'total_price', 'sale_date'];
    
    protected $casts = [
        'total_price' => 'decimal:2',
        'sale_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}