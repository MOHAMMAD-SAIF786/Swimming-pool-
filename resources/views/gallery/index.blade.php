@extends('layouts.app')

@section('title', 'Swimming Pool Projects in Ranchi | Ready Made Swimming Pool')
@section('meta_description', 'Explore FRP, fiberglass, rooftop, above-ground and custom inground pool projects by Ready Made Swimming Pool across Ranchi, Jharkhand and Bihar.')

@section('content')
<!-- Header Banner -->
<section class="bg-[#0b2545] py-16 text-center text-white">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-extrabold mb-2">Photo Gallery</h1>
        <div class="text-xs text-gray-300 flex justify-center gap-2">
            <a href="{{ url('/') }}" class="hover:underline">Home</a>
            <span>/</span>
            <span class="text-blue-400">Gallery</span>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-16 px-6 bg-white" x-data="{ openModal: false, activeImg: '' }">
    <div class="container mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galleries as $item)
        <div class="group relative bg-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition cursor-pointer aspect-square"
             @click="activeImg = '{{ \App\Support\Media::url($item->image) }}'; openModal = true">
            <img src="{{ \App\Support\Media::url($item->image) }}" alt="{{ $item->title ?: 'Swimming pool project gallery image' }}"
                loading="lazy" decoding="async"
                width="640" height="640"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            
            @if($item->title)
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white text-xs font-semibold translate-y-full group-hover:translate-y-0 transition duration-300">
                {{ $item->title }}
            </div>
            @endif
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-400 text-sm">
            No gallery images found.
        </div>
        @endforelse
    </div>

    <div class="mt-8 container mx-auto">
        {{ $galleries->links() }}
    </div>

    <!-- Lightbox Modal -->
    <div x-show="openModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm transition-opacity"
         style="display: none;"
         @click.away="openModal = false">
        
        <div class="relative max-w-4xl max-h-[90vh]">
            <button @click="openModal = false" 
                    class="absolute -top-10 right-0 text-white bg-gray-800 hover:bg-red-600 w-8 h-8 rounded-full flex items-center justify-center font-bold transition">
                &times;
            </button>
            <img :src="activeImg" alt="Expanded swimming pool project gallery image" loading="lazy" decoding="async" width="1200" height="800" class="max-w-full max-h-[85vh] rounded-xl shadow-2xl object-contain">
        </div>
    </div>
</section>
@endsection