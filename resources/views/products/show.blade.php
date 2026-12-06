@extends('layouts.app')

@php
    $productSeoName = $product->name ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $product->slug));
    $productSeoTitle = \App\Support\SeoMetadata::title($productSeoName, ' | Ready Made Swimming Pool');
    $productSeoDescription = \App\Support\SeoMetadata::description(
        $productSeoName . '. ' . $product->description,
        'Explore swimming pool products and supplies from Ready Made Swimming Pool in Ranchi, Jharkhand.'
    );
@endphp
@section('title', $productSeoTitle)
@section('meta_description', $productSeoDescription)

@section('content')
@php
    $mainImage = $product->image ? \App\Support\Media::url($product->image) : asset('images/placeholder.png');
    $productName = $product->name ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $product->slug));
    $categoryName = $product->parent?->title ?? $product->title;
@endphp

<div class="bg-gray-100 min-h-screen py-10" x-data="{ activeImage: '{{ $mainImage }}' }">
    <div class="container mx-auto px-6 max-w-6xl">
        <p class="text-xs text-gray-600 mb-6">
            Home / Products
            @if($categoryName)
                / <a href="{{ route('products.category', ['title' => $categoryName]) }}" class="hover:underline">{{ $categoryName }}</a>
            @endif
            / <span class="text-blue-600 font-semibold">{{ $productName }}</span>
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
            
            <!-- Left Side: Main Image -->
            <div class="space-y-4">
                <div class="w-full h-96 bg-gray-50 rounded-xl overflow-hidden border border-gray-200 flex items-center justify-center">
                    <img src="{{ $mainImage }}" :src="activeImage" alt="{{ $productName }}"
                        loading="eager" fetchpriority="high" decoding="async"
                        width="800" height="600"
                        class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Right Side: Details -->
            <div>
                @if($categoryName)
                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-full">
                        {{ $categoryName }}
                    </span>
                @endif

                <h1 class="text-3xl font-bold text-[#0b2545] mt-3 mb-4">{{ $productName }}</h1>
                
                <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $product->description }}
                </div>
            </div>

        </div>

        <!-- Agar is product ke neeche sub-items / children hain toh dikhao -->
        @if($product->children && $product->children->count() > 0)
            <div class="mt-10 bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold text-[#0b2545] mb-6">More in {{ $productName }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($product->children as $child)
                        @php
                            $childName = $child->name ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $child->slug));
                        @endphp
                        <a href="{{ route('products.show', $child->slug) }}"
                           class="block border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition bg-gray-50">
                            @if($child->image)
                                <img src="{{ \App\Support\Media::url($child->image) }}"
                                     alt="{{ $childName }}"
                                     loading="lazy" decoding="async"
                                     width="640" height="440"
                                     class="w-full h-44 object-cover">
                            @endif
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900">{{ $childName }}</h3>
                                @if($child->description)
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                        {{ Str::limit(strip_tags($child->description), 100) }}
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection