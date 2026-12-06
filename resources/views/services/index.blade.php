@extends('layouts.app')

@section('title', 'Swimming Pool Services in Ranchi | Ready Made Swimming Pool')
@section('meta_description', 'Pool inspection, custom design, installation, filtration, repair and maintenance from Ready Made Swimming Pool in Ranchi, Jharkhand and Bihar.')

@section('content')
<section class="bg-gray-100 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-6xl">
        <h1 class="text-3xl font-bold text-[#0b2545] mb-2 text-center">Swimming Pool Services</h1>
        <p class="text-sm text-gray-600 text-center mb-8">Home / Services</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group block hover:shadow-md transition">
                    @if($service->image)
                        <img src="{{ \App\Support\Media::url($service->image) }}" alt="{{ $service->title }}" loading="lazy" decoding="async" width="640" height="416" class="w-full h-52 object-cover">
                    @endif
                    <div class="p-5">
                        <h2 class="text-lg font-bold text-gray-800">{{ $service->title }}</h2>
                        @if($service->description)
                            <p class="text-sm text-gray-600 mt-2">{{ \Illuminate\Support\Str::limit(strip_tags($service->description), 150) }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center py-12 text-gray-500 text-sm">No services available right now.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
