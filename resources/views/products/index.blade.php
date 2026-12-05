@extends('layouts.app')

@section('title', 'Swimming Pool Products in Ranchi | Gaurav International')
@section('meta_description', 'Explore swimming pool pumps, filters, fittings and equipment from Gaurav International in Ranchi, serving residential and commercial projects across Bihar.')

@section('content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl font-bold text-[#0b2545] mb-2 text-center">Our Products</h1>
        <p class="text-sm text-gray-600 text-center mb-8">Home / Products</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group block hover:shadow-md transition">
                <div class="w-full h-52 bg-gray-900 overflow-hidden">
                    <img src="{{ \App\Support\Media::url($product->image) }}" alt="{{ $product->name }}"
                        loading="lazy" decoding="async"
                        width="640" height="416"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-5">
                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">{{ $product->title }}</span>
                    <h2 class="text-lg font-bold text-gray-800 mt-1 mb-2 group-hover:text-blue-600 transition">{{ $product->name }}</h2>
                    <p class="text-xs text-gray-600 line-clamp-2">{{ $product->description }}</p>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500 text-sm">
                No products available right now.
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection