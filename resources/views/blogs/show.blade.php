@extends('layouts.app')

@php
    $blogSeoTitle = \App\Support\SeoMetadata::title($blog->title, ' | Ready Made Swimming Pool');
    $blogSeoDescription = \App\Support\SeoMetadata::description(
        $blog->title . '. ' . ($blog->excerpt ?: ''),
        'Read pool construction, filtration and maintenance guidance from Ready Made Swimming Pool in Ranchi, Jharkhand.'
    );
@endphp
@section('title', $blogSeoTitle)
@section('meta_description', $blogSeoDescription)
@section('og_type', 'article')

@section('content')
<!-- Breadcrumb Header -->
<div class="bg-gray-50 py-4 border-b border-gray-200">
    <div class="container mx-auto px-6 text-xs text-gray-500 flex items-center gap-2">
        <a href="{{ url('/') }}" class="hover:underline">Home</a>
        <span>/</span>
        <span class="text-[#0b2545] font-semibold truncate">{{ $blog->title }}</span>
    </div>
</div>

<section class="py-12 px-6 bg-white">
    <div class="container mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Side: Main Blog Content -->
        <div class="lg:col-span-2 space-y-6">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2545] leading-snug">
                {{ $blog->title }}
            </h1>

            @if($blog->image)
            <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-200">
                <img src="{{ \App\Support\Media::url($blog->image) }}" alt="{{ $blog->title }}"
                    loading="eager" fetchpriority="high" decoding="async"
                    width="1200" height="675"
                    class="w-full max-h-[450px] object-cover">
            </div>
            @endif

            <div class="prose max-w-none text-gray-700 text-sm leading-relaxed space-y-4">
                {!! $blog->content !!}
            </div>
        </div>

        <!-- Right Side: Recent Posts Sidebar -->
        <div class="space-y-6">
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
                <h2 class="text-lg font-bold text-[#0b2545] mb-4 pb-2 border-b border-gray-200">Recent Posts</h2>
                
                <div class="space-y-4">
                    @forelse($recentBlogs as $recent)
                    <div class="flex gap-4 items-center group">
                        @if($recent->image)
                        <img src="{{ \App\Support\Media::url($recent->image) }}" alt="{{ $recent->title }}"
                            loading="lazy" decoding="async" width="160" height="128" class="w-20 h-16 object-cover rounded-lg shrink-0">
                        @endif
                        <div>
                            <span class="text-[10px] text-gray-400 font-semibold block">
                                {{ $recent->published_date ? \Carbon\Carbon::parse($recent->published_date)->format('M d Y') : $recent->created_at->format('M d Y') }}
                            </span>
                            <h3 class="text-xs font-bold text-[#0b2545] group-hover:text-blue-600 transition leading-snug mt-0.5">
                                <a href="{{ route('blogs.show', $recent->slug) }}">{{ $recent->title }}</a>
                            </h3>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400">No recent posts.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection