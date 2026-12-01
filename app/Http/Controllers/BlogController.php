<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest('published_date')->paginate(6);
        return view('blogs.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $recentBlogs = Blog::where('slug', '!=', $slug)->latest('published_date')->take(3)->get();
        
        return view('blogs.show', compact('blog', 'recentBlogs'));
    }
}