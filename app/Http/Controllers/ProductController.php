<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(9);
        return view('products.index', compact('products'));
    }

    public function show($slug)
    {
       $product = Product::with(['parent', 'children'])
          ->where('slug', $slug)
          ->firstOrFail();

       return view('products.show', compact('product'));
    }

    public function categoryProducts($title)
    {
       $decodedTitle = urldecode($title);

       $category = \App\Models\ProductCategory::whereRaw('LOWER(TRIM(title)) = ?', [strtolower(trim($decodedTitle))])->first();
       $products = Product::whereRaw('LOWER(TRIM(title)) = ?', [strtolower(trim($decodedTitle))])->latest()->get();

       return view('products.category', compact('products', 'decodedTitle', 'category'));
    }

    
}
