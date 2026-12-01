<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Parent category (Main Product)
    public function parent()
    {
        return $this->belongsTo(Product::class, 'parent_id');
    }

    // Sub-products (Child Products)
    public function children()
    {
        return $this->hasMany(Product::class, 'parent_id');
    }

    public function images()
    {
    return $this->hasMany(ProductImage::class);
    }
}