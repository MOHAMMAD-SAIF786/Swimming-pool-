<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'gallery_images' => 'array',
    ];

    // Parent category (Main Service)
    public function parent()
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }

    // Sub-categories (Child Services)
    public function children()
    {
        return $this->hasMany(Service::class, 'parent_id');
    }
}
