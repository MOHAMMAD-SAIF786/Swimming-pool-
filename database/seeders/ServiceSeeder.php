<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Jacuzzi And Other Related Work',
                'description' => 'Ready Made Swimming Pool delivers professional Jacuzzi installation and related hydrotherapy system services designed for relaxation and therapeutic benefits.',
                'image' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'Sewage Treatment Plant (STP)',
                'description' => 'Ready Made Swimming Pool delivers professional sewage treatment plant installation for effective wastewater management and environmental protection.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb18f86f8?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'FRP Pool',
                'description' => 'An FRP Pool—Fiberglass Reinforced Plastic Pool—is a high-performance swimming pool made from layers of woven fiberglass infused with a strong polymer resin.',
                'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=600&auto=format&fit=crop'
            ],
        ];

        foreach ($services as $srv) {
            Service::create([
                'title' => $srv['title'],
                'slug' => Str::slug($srv['title']),
                'description' => $srv['description'],
                'image' => $srv['image'],
            ]);
        }
    }
}