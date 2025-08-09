<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandProduct extends Model
{
    use HasFactory;

    protected $table = 'brands_products';

    protected $fillable = [
        'product_id',
        'brand_id'
    ];
}
