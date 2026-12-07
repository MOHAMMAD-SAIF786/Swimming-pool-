<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @php
        $seoBaseUrl = rtrim((string) config('app.url'), '/');
        $seoTitle = trim($__env->yieldContent('title', 'Swimming Pool Contractor in Ranchi | Ready Made Swimming Pool'));
        $seoOgTitle = trim($__env->yieldContent('og_title', $seoTitle));
        $seoDescription = html_entity_decode(
            trim($__env->yieldContent('meta_description', 'Ready Made Swimming Pool builds FRP, fiberglass, rooftop, above-ground and custom inground pools in Ranchi, Jharkhand and Bihar.')),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
        $seoCanonical = $seoBaseUrl . '/' . ltrim(request()->path(), '/');
        $seoPageNumber = request()->query('page');
        if (is_numeric($seoPageNumber) && (int) $seoPageNumber > 1) {
            $seoCanonical .= '?page=' . (int) $seoPageNumber;
        }
        $seoImage = trim($__env->yieldContent('og_image', $seoBaseUrl . '/images/ready-made-swimming-pool-logo.png'));
        if (!\Illuminate\Support\Str::startsWith($seoImage, ['http://', 'https://'])) {
            $seoImage = $seoBaseUrl . '/' . ltrim($seoImage, '/');
        }
        $seoType = trim($__env->yieldContent('og_type', 'website'));
        $seoSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'HomeAndConstructionBusiness',
            'name' => 'Ready Made Swimming Pool',
            'url' => $seoBaseUrl . '/',
            'image' => $seoBaseUrl . '/images/ready-made-swimming-pool-logo.png',
            'telephone' => $siteSettings['phone'] ?? null,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Ranchi',
                'addressRegion' => 'Jharkhand',
                'addressCountry' => 'IN',
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Ranchi'],
                ['@type' => 'AdministrativeArea', 'name' => 'Jharkhand'],
                ['@type' => 'AdministrativeArea', 'name' => 'Bihar'],
            ],
        ], fn ($value) => $value !== null && $value !== '');
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta property="og:title" content="{{ $seoOgTitle }}">
    <meta property="og:site_name" content="Ready Made Swimming Pool">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:type" content="{{ $seoType }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <script type="application/ld+json">
        @json($seoSchema)
    </script>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @yield('head')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

@php
    $siteTitle = 'Ready Made Swimming Pool';
    $headerLogo = !empty($siteSettings['logo'])
        ? \App\Support\Media::url($siteSettings['logo'])
        : asset('images/ready-made-swimming-pool-logo.png');

    $homeUrl = url('/');
    $aboutUrl = \Illuminate\Support\Facades\Route::has('about') ? route('about') : url('/about');
    $galleryUrl = \Illuminate\Support\Facades\Route::has('gallery.index') ? route('gallery.index') : url('/gallery');
    $videosUrl = \Illuminate\Support\Facades\Route::has('videos.index') ? route('videos.index') : url('/videos');
    $blogsUrl = \Illuminate\Support\Facades\Route::has('blogs.index') ? route('blogs.index') : url('/blogs');
    $contactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');

    $isHomeActive = request()->is('/');
    $isAboutActive = request()->routeIs('about') || request()->is('about');
    $isProductsActive = request()->routeIs('products.*') || request()->is('products*');
    $isServicesActive = request()->routeIs('services.*') || request()->is('services*');
    $isGalleryActive = request()->routeIs('gallery.*') || request()->is('gallery*');
    $isVideosActive = request()->routeIs('videos.*') || request()->is('videos*');
    $isBlogsActive = request()->routeIs('blogs.*') || request()->is('blogs*');
    $isContactActive = request()->routeIs('contact') || request()->is('contact');
@endphp

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    <!-- Top Contact Bar -->
    <div class="bg-[#0b2545] text-white py-3 px-6 shadow-inner">
        <div
            class="container mx-auto flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0 text-sm">
            <!-- Contact Details -->
            <div class="flex flex-wrap items-center space-x-6 font-medium">
                @if(!empty($siteSettings['phone']))
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-phone text-blue-400"></i> {{ $siteSettings['phone'] }}
                </span>
                @endif

                @if(!empty($siteSettings['phone_alternate']))
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-phone text-blue-400"></i> {{ $siteSettings['phone_alternate'] }}
                </span>
                @endif

                @if(!empty($siteSettings['email']))
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-envelope text-blue-400"></i> {{ $siteSettings['email'] }}
                </span>
                @endif
            </div>

            <!-- Social Icons -->
            <div class="flex items-center space-x-4 text-base">
                <span class="text-gray-300 text-xs font-semibold uppercase tracking-wider">Follow Us:-</span>
                @if(!empty($siteSettings['facebook']))
                <a href="{{ $siteSettings['facebook'] }}" target="_blank" class="hover:text-blue-400 transition"><i
                        class="fa-brands fa-facebook-f"></i></a>
                @endif
                @if(!empty($siteSettings['instagram']))
                <a href="{{ $siteSettings['instagram'] }}" target="_blank" class="hover:text-pink-400 transition"><i
                        class="fa-brands fa-instagram"></i></a>
                @endif
                @if(!empty($siteSettings['youtube']))
                <a href="{{ $siteSettings['youtube'] }}" target="_blank" class="hover:text-red-500 transition"><i
                        class="fa-brands fa-youtube"></i></a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-3 flex justify-between items-center" x-data="{ open: false }">

            <!-- Logo Section -->
            <a href="{{ $homeUrl }}" class="flex items-center shrink-0" aria-label="{{ $siteTitle }} home">
                <img src="{{ $headerLogo }}" alt="{{ $siteTitle }}"
                    loading="eager" decoding="async"
                    width="210" height="56"
                    class="h-12 md:h-14 w-auto max-w-[180px] md:max-w-[210px] object-contain">
            </a>

            <!-- Desktop Menu Links -->
            <nav class="hidden lg:flex items-center space-x-7 text-sm font-bold text-gray-700">
                <a href="{{ $homeUrl }}"
                    class="{{ $isHomeActive ? 'text-blue-600' : 'hover:text-blue-600 transition' }}">Home</a>
                <a href="{{ $aboutUrl }}"
                    class="{{ $isAboutActive ? 'text-blue-600' : 'hover:text-blue-600 transition' }}">About Us</a>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center gap-1 text-sm font-semibold {{ $isProductsActive ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        Products <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>

                    <div x-show="open" @click.away="open = false" x-cloak
                        class="absolute left-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg py-2 z-50">
                        @foreach($navCategories as $cat)
                        <a href="{{ route('products.category', ['title' => $cat->title]) }}"
                            class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                            {{ $cat->title }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative" x-data="{ serviceOpen: false, activeCategory: null }">
                    <!-- Services Button -->
                    <button @click="serviceOpen = !serviceOpen" @mouseenter="serviceOpen = true"
                        class="hover:text-blue-600 transition flex items-center gap-1 text-sm font-semibold {{ $isServicesActive ? 'text-blue-600' : 'text-gray-700' }}">
                        Services <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <!-- Main Dropdown Box -->
                    <div x-show="serviceOpen" @mouseleave="serviceOpen = false; activeCategory = null" x-cloak
                        class="absolute left-0 mt-2 w-72 bg-white border border-gray-200 rounded-xl shadow-xl py-2 z-50">
                        @foreach($mainServices as $service)
                        <div @mouseenter="activeCategory = {{ $service->id }}" class="relative group">
                            <a href="{{ route('services.show', $service->slug) }}"
                                class="flex items-center justify-between px-4 py-2.5 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 font-medium">
                                <span>{{ $service->title }}</span>
                                @if($service->children->count() > 0)
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                @endif
                            </a>

                            <!-- Sub-menu (Right side popup) -->
                            @if($service->children->count() > 0)
                            <div x-show="activeCategory === {{ $service->id }}" x-cloak
                                class="absolute left-full top-0 w-64 bg-white border border-gray-200 rounded-xl shadow-xl py-2 ml-1 z-50">
                                @foreach($service->children as $sub)
                                <a href="{{ route('services.show', $sub->slug) }}"
                                    class="block px-4 py-2 text-xs text-gray-600 hover:bg-blue-50 hover:text-blue-600">
                                    {{ $sub->title }}
                                </a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ $galleryUrl }}"
                    class="{{ $isGalleryActive ? 'text-blue-600' : 'hover:text-blue-600 transition' }}">Gallery</a>
                <a href="{{ $videosUrl }}"
                    class="{{ $isVideosActive ? 'text-blue-600' : 'hover:text-blue-600 transition' }}">Videos</a>
                <a href="{{ $blogsUrl }}"
                    class="{{ $isBlogsActive ? 'text-blue-600' : 'hover:text-blue-600 transition' }}">Blogs</a>
                <a href="{{ $contactUrl }}"
                    class="{{ $isContactActive ? 'text-blue-600' : 'hover:text-blue-600 transition' }}">Contact Us</a>
            </nav>

            <!-- Mobile Menu Toggle Button -->
            <button @click="open = !open" class="lg:hidden text-gray-700 focus:outline-none text-2xl">
                <i class="fa-solid" :class="open ? 'fa-xmark' : 'fa-bars'"></i>
            </button>

            <!-- Mobile Dropdown Menu -->
            <div x-show="open" @click.away="open = false" x-cloak
                class="lg:hidden absolute top-full left-0 w-full bg-white shadow-lg border-t border-gray-100 py-4 px-6 flex flex-col space-y-2.5 font-semibold text-gray-700 z-50">
                <a href="{{ $homeUrl }}"
                    class="py-1 {{ $isHomeActive ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }}">Home</a>
                <a href="{{ $aboutUrl }}"
                    class="py-1 {{ $isAboutActive ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }}">About Us</a>

                <div class="relative" x-data="{ dropdownOpen: {{ $isProductsActive ? 'true' : 'false' }} }">
                    <!-- Trigger Button -->
                    <button @click="dropdownOpen = !dropdownOpen"
                        class="w-full flex items-center justify-between text-sm font-semibold py-1.5 {{ $isProductsActive ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        <span>Products</span>
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"
                            :class="{ 'rotate-180': dropdownOpen }"></i>
                    </button>

                    <!-- Dropdown List -->
                    <div x-show="dropdownOpen" x-cloak class="pl-4 space-y-1.5 py-1.5 border-l border-gray-200 ml-2">
                        @foreach($navCategories as $cat)
                        @php $catUrl = route('products.category', urlencode($cat->title)); @endphp
                        <a href="{{ $catUrl }}"
                            class="block py-1 text-xs {{ request()->fullUrlIs($catUrl . '*') ? 'text-blue-600 font-bold' : 'text-gray-600 hover:text-blue-600' }}">
                            {{ $cat->title }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative" x-data="{ mobileServiceOpen: {{ $isServicesActive ? 'true' : 'false' }}, openSub: null }">
                    <button @click="mobileServiceOpen = !mobileServiceOpen"
                        class="w-full flex items-center justify-between text-sm font-semibold py-1.5 {{ $isServicesActive ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        <span>Services</span>
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"
                            :class="{ 'rotate-180': mobileServiceOpen }"></i>
                    </button>

                    <div x-show="mobileServiceOpen" x-cloak class="pl-4 space-y-2 py-1.5 border-l border-gray-200 ml-2">
                        @foreach($mainServices as $service)
                        @php $srvUrl = route('services.show', $service->slug); @endphp
                        <div>
                            <div class="flex items-center justify-between py-1 text-xs font-medium">
                                <a href="{{ $srvUrl }}"
                                    class="{{ request()->is('services/' . $service->slug) ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                                    {{ $service->title }}
                                </a>
                                @if($service->children->count() > 0)
                                <button @click="openSub = (openSub === {{ $service->id }} ? null : {{ $service->id }})">
                                    <i class="fa-solid fa-chevron-down text-[8px] transition-transform duration-200"
                                        :class="{ 'rotate-180': openSub === {{ $service->id }} }"></i>
                                </button>
                                @endif
                            </div>

                            @if($service->children->count() > 0)
                            <div x-show="openSub === {{ $service->id }}" x-cloak class="pl-4 space-y-1 py-1">
                                @foreach($service->children as $sub)
                                @php $subUrl = route('services.show', $sub->slug); @endphp
                                <a href="{{ $subUrl }}"
                                    class="block py-1 text-[11px] {{ request()->is('services/' . $sub->slug) ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' }}">
                                    {{ $sub->title }}
                                </a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ $galleryUrl }}"
                    class="py-1 {{ $isGalleryActive ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }}">Gallery</a>
                <a href="{{ $videosUrl }}"
                    class="py-1 {{ $isVideosActive ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }}">Videos</a>
                <a href="{{ $blogsUrl }}"
                    class="py-1 {{ $isBlogsActive ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }}">Blogs</a>
                <a href="{{ $contactUrl }}"
                    class="py-1 {{ $isContactActive ? 'text-blue-600 font-bold' : 'hover:text-blue-600' }}">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- Main Dynamic Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    @php
    $siteTitle = 'Ready Made Swimming Pool';
    $footerLogo = !empty($siteSettings['logo'])
    ? \App\Support\Media::url($siteSettings['logo'])
    : asset('images/ready-made-swimming-pool-logo.png');

    $adminLoginUrl = route('admin.login');
    @endphp

    <footer class="bg-[#07182c] text-gray-300 pt-14 pb-8 border-t border-gray-800">
        <div
            class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-12 border-b border-gray-800 text-sm">

            <!-- Col 1: Logo + Title + About + Admin Login Button -->
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ $homeUrl }}" class="inline-flex items-center gap-3 group">
                    <img src="{{ $footerLogo }}" alt="{{ $siteTitle }}"
                        loading="lazy" decoding="async"
                        width="150" height="44"
                        class="h-11 w-auto max-w-[150px] object-contain rounded-md bg-white p-1">
                    <span class="text-white font-bold text-lg sm:text-xl group-hover:text-sky-400 transition">
                        {{ $siteTitle }}
                    </span>
                </a>

                <p class="text-gray-400 leading-relaxed text-xs max-w-md">
                    {{ $siteSettings['footer_about'] ?? 'Leading manufacturers & suppliers of swimming pool filters, commercial water treatment equipment, and water fountain setups across India.' }}
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-3">
                    <a href="{{ $adminLoginUrl }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition shadow-sm">
                        <i class="fa-solid fa-user-shield"></i>
                        <span>Official Admin Login</span>
                    </a>
                </div>
            </div>

            <!-- Col 2: Dynamic Products -->
            <div>
                <h2 class="text-white font-bold text-base mb-4">Products</h2>
                <ul class="space-y-2.5 text-xs">
                    @forelse($footerProducts as $prod)
                    @php
                    $prodUrl = \Illuminate\Support\Facades\Route::has('products.show') && !empty($prod->slug)
                    ? route('products.show', $prod->slug)
                    : url('/products/category/' . urlencode($prod->title));
                    @endphp
                    <li>
                        <a href="{{ $prodUrl }}" class="hover:text-sky-400 transition flex items-center gap-2">
                            <span class="text-sky-400">›</span>
                            <span>{{ $prod->title }}</span>
                        </a>
                    </li>
                    @empty
                    <li class="text-gray-500">No products added yet</li>
                    @endforelse
                </ul>
            </div>

            <!-- Col 3: Dynamic Services -->
            <div>
                <h2 class="text-white font-bold text-base mb-4">Services</h2>
                <ul class="space-y-2.5 text-xs">
                    @forelse($footerServices as $srv)
                    @php
                    $srvUrl = \Illuminate\Support\Facades\Route::has('services.show') && !empty($srv->slug)
                    ? route('services.show', $srv->slug)
                    : url('/services/' . ($srv->slug ?? $srv->id));
                    @endphp
                    <li>
                        <a href="{{ $srvUrl }}" class="hover:text-sky-400 transition flex items-center gap-2">
                            <span class="text-sky-400">›</span>
                            <span>{{ $srv->title }}</span>
                        </a>
                    </li>
                    @empty
                    <li class="text-gray-500">No services added yet</li>
                    @endforelse
                </ul>
            </div>

            <!-- Col 4: Quick Links, Policies & Contact Info -->
            <div class="space-y-6">
                <div>
                    <h2 class="text-white font-bold text-base mb-3">Quick Links & Policies</h2>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ $homeUrl }}" class="hover:text-sky-400 transition flex items-center gap-2">
                                <span class="text-sky-400">›</span>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $aboutUrl }}" class="hover:text-sky-400 transition flex items-center gap-2">
                                <span class="text-sky-400">›</span>
                                <span>About Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#enquiry') }}"
                                class="hover:text-sky-400 transition flex items-center gap-2">
                                <span class="text-sky-400">›</span>
                                <span>Contact Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms.conditions') }}"
                                class="hover:text-sky-400 transition flex items-center gap-2">
                                <span class="text-sky-400">›</span>
                                <span>Terms & Conditions</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('privacy.policy') }}"
                                class="hover:text-sky-400 transition flex items-center gap-2">
                                <span class="text-sky-400">›</span>
                                <span>Privacy Policy</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-white font-bold text-base mb-3">Contact Info</h2>
                    <ul class="space-y-2.5 text-xs">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-sky-400 mt-0.5"></i>
                            <span>{{ $siteSettings['address'] ?? 'Argora Chowk, Ranchi, Jharkhand' }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-sky-400"></i>
                            <span>{{ $siteSettings['phone'] ?? '+91-9717485190' }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-sky-400"></i>
                            <span>{{ $siteSettings['email'] ?? 'info@swimmingpool.com' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        <div
            class="container mx-auto px-6 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} {{ $siteTitle }}. All Rights Reserved.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('terms.conditions') }}"
                    class="hover:text-gray-300 transition">Terms & Conditions</a>
                <span>•</span>
                <a href="{{ route('privacy.policy') }}"
                    class="hover:text-gray-300 transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <!-- Floating Action Buttons -->
    @if(!empty($siteSettings['whatsapp']))
    <div class="fixed bottom-5 left-5 z-40">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp']) }}" target="_blank"
            class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-full shadow-xl flex items-center gap-2 font-semibold text-sm transition">
            <i class="fa-brands fa-whatsapp text-xl"></i> Whatsapp
        </a>
    </div>
    @endif

    <div class="fixed bottom-5 right-5 z-40 flex flex-col space-y-2">
        @if(!empty($siteSettings['phone']))
        <a href="tel:{{ $siteSettings['phone'] }}"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded shadow-lg flex items-center gap-2 text-xs font-bold uppercase tracking-wider transition">
            <i class="fa-solid fa-phone"></i> Call Now
        </a>
        @endif
    </div>

</body>

</html>