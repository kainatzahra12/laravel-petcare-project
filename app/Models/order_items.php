<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order_items extends Model
{
    protected $fillable = ['order_id', 'product_id', 'shelter_id', 'quantity', 'price'];

    public function order()
{
    return $this->belongsTo(\App\Models\orders::class, 'order_id');
}

public function product()
{
    return $this->belongsTo(\App\Models\Product::class, 'product_id');
}


    public function shelter()
    {
        return $this->belongsTo(User::class, 'shelter_id');
    }
    
}
