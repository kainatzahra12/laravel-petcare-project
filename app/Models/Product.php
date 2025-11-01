<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'shelter_id', 'name', 'description', 'price', 'stock', 'category', 'photo'
    ];

    public function shelter()
    {
        return $this->belongsTo(User::class, 'shelter_id');
    }
}
