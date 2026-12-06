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

<section class="bg-white py-8 w-full px-[20px]">
    <div class="max-w-6xl mx-auto">
        <!-- Breadcrumb -->
        <div class="text-xs sm:text-sm text-gray-500 mb-6 flex items-center gap-2 flex-wrap">
            <a href="{{ url('/') }}" class="hover:text-sky-600">Home</a>
            <span>→</span>
            @if($service->parent)
                <a href="{{ route('services.show', $service->parent->slug) }}" class="hover:text-sky-600">
                    {{ $service->parent->title }}
                </a>
                <span>→</span>
            @endif
            <span class="text-gray-800 font-semibold">{{ $service->title }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Main Image & 3 Clickable Thumbnails -->
            <div class="lg:col-span-5">
                <div class="w-full h-72 sm:h-96 rounded-2xl overflow-hidden bg-gray-100 shadow-sm border border-gray-200 flex items-center justify-center">
                    @if($galleryUrls->count() > 0)
                        <img id="mainServiceImage"
                             src="{{ $mainImage }}"
                             alt="{{ $service->title }}"
                             loading="eager" fetchpriority="high" decoding="async"
                             width="900" height="600"
                             class="w-full h-full object-cover transition duration-200">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            No Image Available
                        </div>
                    @endif
                </div>

                @if($galleryUrls->count() > 0)
                    <div class="mt-4 flex items-center gap-3">
                        @foreach($galleryUrls as $index => $thumbUrl)
                            <button type="button"
                                    onclick="changeServiceImage(this, '{{ $thumbUrl }}')"
                                    class="service-thumb w-20 h-16 rounded-lg overflow-hidden border-2 p-0.5 bg-white transition cursor-pointer {{ $index === 0 ? 'border-sky-500 opacity-100' : 'border-gray-200 opacity-75 hover:opacity-100' }}">
                                <img src="{{ $thumbUrl }}"
                                     alt="{{ $service->title }} thumbnail {{ $index + 1 }}"
                                     loading="lazy" decoding="async"
                                     width="192" height="128"
                                     class="w-full h-full object-cover rounded-md">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column: Title, Big Dimension & Point-wise Description -->
            <div class="lg:col-span-7">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 leading-tight">
                    {{ $service->title }}
                </h1>

                @if(!empty($service->dimension))
                    <p class="text-xl sm:text-2xl font-semibold text-gray-800 mt-2">
                        {{ $service->dimension }}
                    </p>
                @endif

                <div class="mt-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-sky-600 flex items-center gap-2 mb-3">
                        <span>Description</span>
                        <span>🏊</span>
                    </h2>

                    @foreach($paragraphs as $para)
                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed mb-3">
                            {{ $para }}
                        </p>
                    @endforeach

                    @if(count($bullets) > 0)
                        <ul class="space-y-2 my-4">
                            @foreach($bullets as $point)
                                <li class="flex items-start gap-2.5 text-sm sm:text-base text-gray-800">
                                    <span class="text-gray-800 font-semibold mt-0.5">→</span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @foreach($afterNotes as $note)
                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed mt-3">
                            {{ $note }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function changeServiceImage(btn, url) {
        const mainImg = document.getElementById('mainServiceImage');
        if (mainImg) {
            mainImg.src = url;
        }
        document.querySelectorAll('.service-thumb').forEach((el) => {
            el.classList.remove('border-sky-500', 'opacity-100');
            el.classList.add('border-gray-200', 'opacity-75');
        });
        btn.classList.remove('border-gray-200', 'opacity-75');
        btn.classList.add('border-sky-500', 'opacity-100');
    }
</script>
@endsection