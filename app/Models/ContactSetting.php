<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge',
        'title',
        'subtitle',
        'phone_1',
        'phone_2',
        'email_1',
        'email_2',
        'address',
        'pin_code',
        'map_embed_url',
    ];
}