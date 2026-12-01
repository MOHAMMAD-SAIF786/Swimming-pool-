<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $table = 'about_sections';
    protected $fillable = [
        'badge', 
        'title', 
        'description_1', 
        'description_2', 
        'image_top', 
        'image_bottom_left', 
        'image_bottom_right',
        'process_badge',
        'process_title',
        'process_subtitle',
    ];
}
