<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'stock',
        'min_stock',
        'price',
        'buy_price',
        'unit',
        'weight',
        'location',
        'image',
        'expired_date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
