@extends('layouts.app')

@section('title', 'Swimming Pool Guides in Ranchi | Ready Made Swimming Pool')
@section('meta_description', 'Pool construction, filtration, maintenance and design advice from Ready Made Swimming Pool, serving Ranchi, Jharkhand and Bihar for your next project.')

@section('content')
<!-- Header Banner -->
<section class="bg-[#0b2545] py-16 text-center text-white">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-extrabold mb-2">Blogs</h1>
        <div class="text-xs text-gray-300 flex justify-center gap-2">
            <a href="{{ url('/') }}" class="hover:underline">Home</a>
            <span>/</span>
            <span class="text-blue-400">Blogs</span>
        </div>
    </div>
</section>

<!-- Blog Cards Grid -->
<section class="py-16 px-6 bg-white">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($blogs as $blog)
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
            <div>
                @if($blog->image)
                    <img src="{{ \App\Support\Media::url($blog->image) }}" alt="{{ $blog->title }}"
                        loading="lazy" decoding="async" width="800" height="520" class="w-full h-52 object-cover">
                @else
                    <div class="w-full h-52 bg-gray-100 flex items-center justify-center text-gray-400">No Image</div>
                @endif
                <div class="p-6">
                    <span class="text-xs text-gray-400 font-semibold block mb-1">
                        {{ $blog->published_date ? \Carbon\Carbon::parse($blog->published_date)->format('M d Y') : $blog->created_at->format('M d Y') }}
                    </span>
                    <h2 class="text-lg font-bold text-[#0b2545] mb-2 hover:text-blue-600 transition">
                        <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                    </h2>
                    <p class="text-gray-600 text-xs leading-relaxed line-clamp-3">
                        {{ $blog->excerpt }}
                    </p>
                </div>
            </div>
            <div class="p-6 pt-0">
                <a href="{{ route('blogs.show', $blog->slug) }}" class="text-blue-600 font-bold text-xs hover:underline inline-flex items-center gap-1">
                    Read More &rarr;
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-12 text-gray-400 text-sm">
            No blogs available right now.
        </div>
        @endforelse
    </div>

    <div class="container mx-auto mt-8">
        {{ $blogs->links() }}
    </div>
</section>
@endsection