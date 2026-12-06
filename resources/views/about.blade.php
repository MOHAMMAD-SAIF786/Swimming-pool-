@extends('layouts.app')

@section('title', 'About Ready Made Swimming Pool | Pool Experts in Ranchi')
@section('meta_description', 'Learn about Ready Made Swimming Pool, a Ranchi manufacturer and contractor building FRP, fiberglass and custom pools across Jharkhand and Bihar.')

@section('content')

<!-- Page Header (Only About Us) -->
<section class="bg-[#0b2545] text-white py-12 px-6">
    <div class="container mx-auto text-center">
        <h1 class="text-3xl md:text-4xl font-black uppercase tracking-wide">About Us</h1>
    </div>
</section>

<!-- Company Intro Section with Left Text & Right 3 Images Layout -->
<section class="py-16 px-6 bg-white">
    <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

        <!-- Left Content -->
        <div>
            <span class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">{{
                $about->badge ?? 'Who We Are' }}</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#0b2545] mt-3 mb-6">
                {{ $about->title ?? 'Engineering Excellence in Water & Pool Solutions' }}
            </h2>
            <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">
                {{ $about->description_1 ?? 'We stand as a trusted leader in aquatic engineering.' }}
            </p>
            <p class="text-gray-600 leading-relaxed mb-6 text-sm md:text-base">
                {{ $about->description_2 ?? 'We combine advanced technology with design.' }}
            </p>

            <div class="grid grid-cols-2 gap-4 text-sm font-bold text-gray-800">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-blue-600"></i> Certified Experts
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-blue-600"></i> Premium Equipment
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-blue-600"></i> On-Time Delivery
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-blue-600"></i> 24/7 Support
                </div>
            </div>
        </div>

        <!-- Right Side: 3 Images Layout (1 Full Width Top, 2 Half Width Bottom) -->
        <div class="flex flex-col gap-4">
            <!-- Top Full-Width Image -->
            <div class="w-full">
                <img src="{{ !empty($about->image_top) ? \App\Support\Media::url($about->image_top) : 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=1000&auto=format&fit=crop' }}"
                    alt="Swimming pool construction project" loading="eager" fetchpriority="high" decoding="async"
                    width="1000" height="560"
                    class="rounded-xl shadow-lg w-full h-56 object-cover">
            </div>
            <!-- Bottom Two Half-Width Images -->
            <div class="grid grid-cols-2 gap-4">
                <img src="{{ !empty($about->image_bottom_left) ? \App\Support\Media::url($about->image_bottom_left) : 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=800&auto=format&fit=crop' }}"
                    alt="Swimming pool design detail" loading="lazy" decoding="async"
                    width="800" height="640"
                    class="rounded-xl shadow-md w-full h-40 object-cover">
                <img src="{{ !empty($about->image_bottom_right) ? \App\Support\Media::url($about->image_bottom_right) : 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800&auto=format&fit=crop' }}"
                    alt="Swimming pool installation detail" loading="lazy" decoding="async"
                    width="800" height="640"
                    class="rounded-xl shadow-md w-full h-40 object-cover">
            </div>
        </div>

    </div>
</section>

<!-- Work Process Section -->
<section class="py-16 px-6 bg-gray-50 border-t border-gray-200">
    <div class="container mx-auto text-center mb-12">
        <span class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-100 px-3 py-1 rounded-full">
            {{ $about->process_badge ?? 'How We Work' }}
        </span>
        <h2 class="text-3xl font-black text-[#0b2545] mt-3">
            {{ $about->process_title ?? 'Our Working Process' }}
        </h2>
        <p class="text-gray-600 text-sm mt-2 max-w-xl mx-auto">
            {{ $about->process_subtitle ?? 'A systematic approach to turn aquatic engineering projects into reality.' }}
        </p>
    </div>

    <div class="container mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
        @foreach($processes as $process)
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 relative">
            <div
                class="w-12 h-12 bg-blue-600 text-white font-black text-lg rounded-lg flex items-center justify-center mb-4 shadow">
                {{ $process->step_number }}
            </div>
            <h3 class="text-lg font-bold text-[#0b2545] mb-2">{{ $process->title }}</h3>
            <p class="text-gray-600 text-xs leading-relaxed">{{ $process->description }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- Client Feedback / Testimonials -->
<section class="py-16 px-6 bg-white">
    <div class="container mx-auto text-center mb-12">
        <span
            class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">Testimonials</span>
        <h2 class="text-3xl font-black text-[#0b2545] mt-3">What Our Clients Say</h2>
        <p class="text-gray-600 text-sm mt-2">Trusted by homeowners, resort managers, and builders.</p>
    </div>

    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($testimonials as $item)
        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between">
            <div>
                <!-- Dynamic Rating Stars -->
                <div class="flex text-yellow-400 text-sm mb-3">
                    @for($i = 1; $i <= 5; $i++) <i class="fa-{{ $i <= $item->rating ? 'solid' : 'regular' }} fa-star">
                        </i>
                        @endfor
                </div>
                <p class="text-gray-700 text-xs leading-relaxed italic mb-4">
                    “{{ $item->feedback }}”
                </p>
            </div>
            <div>
                <p class="font-bold text-[#0b2545] text-sm">{{ $item->name }}</p>
                <span class="text-[10px] text-gray-500 uppercase tracking-widest">{{ $item->designation }}</span>
            </div>
        </div>
        @empty
        <!-- Fallback Static Cards if database is empty -->
        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex text-yellow-400 text-sm mb-3">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-gray-700 text-xs leading-relaxed italic mb-4">
                “The swimming pool setup was completed seamlessly. Top quality filtration units with low maintenance
                requirements. Highly recommended!”
            </p>
            <p class="font-bold text-[#0b2545] text-sm">Rajesh Sharma</p>
            <span class="text-[10px] text-gray-500 uppercase tracking-widest">Resort Owner</span>
        </div>
        @endforelse
    </div>
</section>

@endsection