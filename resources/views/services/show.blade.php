@extends('layouts.app')

@php
    $serviceSeoTitle = \App\Support\SeoMetadata::title($service->title, ' | Ready Made Swimming Pool');
    $serviceSeoDescription = \App\Support\SeoMetadata::description(
        'Service: ' . $service->title . '. ' . $service->description,
        'Explore pool design, installation and maintenance services from Ready Made Swimming Pool in Ranchi, Jharkhand.'
    );
@endphp
@section('title', $serviceSeoTitle)
@section('meta_description', $serviceSeoDescription)

@section('content')
@php
    $galleryUrls = collect();

    if (!empty($service->image)) {
        $galleryUrls->push(\App\Support\Media::url($service->image));
    }

    if (!empty($service->gallery_images) && is_array($service->gallery_images)) {
        foreach ($service->gallery_images as $path) {
            if (!empty($path)) {
                $url = \App\Support\Media::url($path);
                if (!$galleryUrls->contains($url)) {
                    $galleryUrls->push($url);
                }
            }
        }
    }

    $galleryUrls = $galleryUrls->take(3)->values();
    $mainImage = $galleryUrls->first() ?? asset('images/placeholder.png');

    $lines = preg_split('/\r\n|\r|\n/', trim($service->description ?? ''));
    $paragraphs = [];
    $bullets = [];
    $afterNotes = [];

    foreach ($lines as $line) {
        $text = trim($line);
        if ($text === '') {
            continue;
        }

        if (preg_match('/^([-•*]|->|=>)\s*(.+)$/', $text, $matches)) {
            $bullets[] = trim($matches[2]);
        } elseif (count($bullets) > 0) {
            $afterNotes[] = $text;
        } else {
            $paragraphs[] = $text;
        }
    }
@endphp

<div class="bg-white min-h-screen py-10" x-data="{ activeImage: '{{ $mainImage }}' }">
    <div class="container mx-auto px-6 max-w-6xl">
        <p class="text-xs text-gray-500 mb-6">
            Home → <a href="{{ route('services.index') }}" class="hover:underline">Services</a> →
            <span class="text-gray-800 font-medium">{{ $service->title }}</span>
        </p>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Left: Main Image + 3 Clickable Thumbnails -->
            <div class="lg:col-span-6 space-y-4">
                <div class="w-full h-[380px] sm:h-[430px] bg-gray-50 rounded-xl overflow-hidden border border-gray-200 flex items-center justify-center">
                    <img src="{{ $mainImage }}" :src="activeImage"
                         alt="{{ $service->title }}"
                         loading="eager" fetchpriority="high" decoding="async"
                         width="900" height="600"
                         class="w-full h-full object-cover transition duration-200">
                </div>

                @if($galleryUrls->count() > 0)
                    <div class="flex items-center gap-3">
                        @foreach($galleryUrls as $thumbUrl)
                            <button type="button"
                                    @click="activeImage = '{{ $thumbUrl }}'"
                                    :class="activeImage === '{{ $thumbUrl }}' ? 'ring-2 ring-sky-500 border-sky-500 opacity-100' : 'border-gray-200 opacity-75 hover:opacity-100'"
                                    class="w-24 h-16 rounded-lg overflow-hidden border bg-gray-50 transition cursor-pointer">
                                <img src="{{ $thumbUrl }}"
                                     alt="{{ $service->title }} view"
                                     loading="lazy" decoding="async"
                                     width="192" height="128"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Title, Big Dimension, Description & Points -->
            <div class="lg:col-span-6 space-y-5">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight">
                        {{ $service->title }}
                    </h1>

                    @if(!empty($service->dimension))
                        <p class="text-xl sm:text-2xl font-semibold text-gray-800 mt-2">
                            {{ $service->dimension }}
                        </p>
                    @endif
                </div>

                <div class="pt-1">
                    <h2 class="text-xl font-bold text-sky-600 flex items-center gap-2 mb-3">
                        <span>Description</span>
                        <span>🏊</span>
                    </h2>

                    @foreach($paragraphs as $para)
                        <p class="text-sm sm:text-[15px] text-gray-700 leading-relaxed mb-4">
                            {{ $para }}
                        </p>
                    @endforeach

                    @if(count($bullets) > 0)
                        <ul class="space-y-2 my-4">
                            @foreach($bullets as $point)
                                <li class="flex items-start gap-2.5 text-sm sm:text-[15px] text-gray-800">
                                    <span class="text-gray-800 font-semibold mt-0.5">→</span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @foreach($afterNotes as $note)
                        <p class="text-sm text-gray-700 leading-relaxed mt-3">
                            {{ $note }}
                        </p>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection