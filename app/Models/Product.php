<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'name',
        'color',
        'main_category', // add
        'sub_category',
        'description',
        'price',
        'sale_price', // add this
        'stock',
        'image_url',
        'gallery_images',
        'sizes',
    ];
    protected $casts = [
        'sizes' => 'array',
        'gallery_images' => 'array', // add this cast
    ];
}
