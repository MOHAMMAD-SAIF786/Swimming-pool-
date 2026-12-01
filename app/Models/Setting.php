<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'meta_title',
        'logo',
        'favicon',
        'phone',
        'phone_alternate',
        'email',
        'address',
        'footer_about',
        'whatsapp',
        'facebook',
        'instagram',
        'youtube',
    ];
}