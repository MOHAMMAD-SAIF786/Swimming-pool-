<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        // Yahan get() ki jagah paginate() hona zaroori hai taaki links() kaam kare
        $videos = Video::latest()->paginate(9); 
        
        return view('videos.index', compact('videos'));
    }
}