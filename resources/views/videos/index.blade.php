@extends('layouts.app')

@section('title', 'Swimming Pool Videos in Ranchi | Ready Made Swimming Pool')
@section('meta_description', 'Watch pool construction, installation and maintenance videos from Ready Made Swimming Pool, serving Ranchi, Jharkhand and Bihar and learn about pool care.')

@section('content')
<div class="bg-gray-100 min-h-screen py-10" x-data="{ openModal: false, activeVideoUrl: '' }">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl font-bold text-[#0b2545] mb-2 text-center">Videos</h1>
        <p class="text-sm text-gray-600 text-center mb-8">Home / Videos</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($videos as $video)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group cursor-pointer"
                 @click="activeVideoUrl = '{{ $video->embed_url }}'; openModal = true">
                
                <!-- Thumbnail Box -->
                <div class="relative w-full h-52 bg-gray-900 flex items-center justify-center overflow-hidden">
                    @if($video->thumbnail)
                        <img src="{{ \App\Support\Media::url($video->thumbnail) }}" alt="{{ $video->title ?: 'Swimming pool video' }}"
                            loading="lazy" decoding="async"
                            width="640" height="360"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <img src="https://img.youtube.com/vi/{{ Str::afterLast($video->embed_url, '/') }}/hqdefault.jpg" alt="{{ $video->title ?: 'Swimming pool video' }}"
                            loading="lazy" decoding="async"
                            width="640" height="360"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @endif
                    
                    <!-- Play Button Overlay -->
                    <div class="absolute w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition">
                        <svg class="w-6 h-6 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>

                <!-- Title Box -->
                <div class="p-4">
                    <h2 class="text-sm font-bold text-gray-800 group-hover:text-blue-600 transition">{{ $video->title }}</h2>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500 text-sm">
                No videos available right now.
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $videos->links() }}
        </div>
    </div>

    <!-- Video Modal Popup -->
    <div x-show="openModal" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
         style="display: none;"
         x-transition.opacity>
        
        <div class="relative w-full max-w-3xl bg-black rounded-xl overflow-hidden shadow-2xl aspect-video flex flex-col items-center justify-center" @click.away="openModal = false; activeVideoUrl = ''">
            
            <!-- Close Button -->
            <button @click="openModal = false; activeVideoUrl = ''" 
                    class="absolute top-3 right-3 z-20 bg-gray-900/80 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-600 transition text-sm font-bold">
                ✕
            </button>

            <!-- YouTube Embed Iframe -->
            <template x-if="openModal">
                <iframe :src="activeVideoUrl" 
                        class="w-full h-full" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                </iframe>
            </template>
        </div>
    </div>
</div>
@endsection