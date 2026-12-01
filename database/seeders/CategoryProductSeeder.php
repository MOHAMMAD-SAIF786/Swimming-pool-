<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Swimming Pool Equipment',
                'description' => 'High-performance pumps, sand filters, LED lights, and automated cleaning accessories.',
                'image' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Water Treatment Plants',
                'description' => 'Industrial & commercial RO plants, softeners, and effluent treatment systems.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb18f86f8?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Decorative Fountains',
                'description' => 'Musical fountains, indoor waterfalls, and outdoor landscape waterbody nozzles.',
                'image' => 'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?q=80&w=600&auto=format&fit=crop'
            ],
        ];

        foreach ($categories as $catData) {
            Category::create([
                'name' => $catData['name'],
                'slug' => Str::slug($catData['name']),
                'description' => $catData['description'],
                'image' => $catData['image'],
            ]);
        }
    }
}