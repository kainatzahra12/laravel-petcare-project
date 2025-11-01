<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    protected $fillable = ['owner_id', 'status', 'total_amount'];

    public function items()
{
    return $this->hasMany(\App\Models\order_items::class, 'order_id');
}


    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
