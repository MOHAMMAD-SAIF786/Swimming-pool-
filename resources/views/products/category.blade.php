@extends('layouts.app')

@php
    $categoryTitle = $category->title ?? $decodedTitle;
    $categorySeoTitle = \App\Support\SeoMetadata::title($categoryTitle, ' | Ready Made Swimming Pool');
    $categorySeoDescription = \App\Support\SeoMetadata::description(
        $categoryTitle . '. ' . ($category->description ?? ''),
        'Explore pool products and equipment from Ready Made Swimming Pool, serving Ranchi, Jharkhand and Bihar.'
    );
@endphp
@section('title', $categorySeoTitle)
@section('meta_description', $categorySeoDescription)

@section('content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-6xl">
        <!-- Header & Description -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 mb-8">
            <h1 class="text-3xl font-extrabold text-[#0b2545] mb-2">
                {{ $categoryTitle }}
            </h1>
            <p class="text-gray-600 text-sm">
                {{ $category->description ?? 'Explore our high-performance range of ' . strtolower($decodedTitle) . ' designed for commercial and residential swimming pools.' }}
            </p>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($products as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition group">
                <div class="h-48 overflow-hidden bg-gray-100">
                    <img src="{{ \App\Support\Media::url($product->image) }}"
                        alt="{{ $product->name ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $product->slug)) }}"
                        loading="lazy" decoding="async"
                        width="640" height="384"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-5">
                    <span class="text-[10px] bg-blue-50 text-blue-600 font-bold px-2.5 py-1 rounded-full uppercase">
                        {{ $category->title ?? $product->title }}
                    </span>
                    <h2 class="text-base font-bold text-gray-900 mt-2">
                        {{ $product->name ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $product->slug)) }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $product->description }}</p>
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center py-12 text-gray-500 text-sm">
                No products found in this category.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection