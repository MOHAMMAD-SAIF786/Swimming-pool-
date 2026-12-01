<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Video extends Model
{
    protected $fillable = ['title', 'youtube_url', 'thumbnail'];

    // Ye accessor ensure karega ki normal YouTube link clean embed link me badal jaye
    public function getEmbedUrlAttribute()
    {
        $url = $this->youtube_url;
        
        // Agar watch?v= format hai
        if (Str::contains($url, 'watch?v=')) {
            $videoId = Str::after($url, 'watch?v=');
            $videoId = Str::before($videoId, '&');
            return "https://www.youtube.com/embed/{$videoId}";
        }
        
        // Agar youtu.be/ short format hai
        if (Str::contains($url, 'youtu.be/')) {
            $videoId = Str::afterLast($url, '/');
            return "https://www.youtube.com/embed/{$videoId}";
        }

        return $url;
    }
}