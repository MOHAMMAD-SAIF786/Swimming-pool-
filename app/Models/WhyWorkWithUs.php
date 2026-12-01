<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyWorkWithUs extends Model
{
    use HasFactory;

    protected $table = 'why_work_with_us';

    protected $guarded = [];

    protected $casts = [
        'cards' => 'array',
    ];
}