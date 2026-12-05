<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Panel - Swimming Pool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#f4f7f6] font-sans">

    <div class="flex h-screen overflow-hidden">

        <!-- Common Sidebar -->
        <div class="hidden md:flex flex-col w-64 bg-white border-r border-gray-200 text-gray-700">
            <div class="flex items-center justify-center h-20 border-b border-gray-200 px-4">
                <h1 class="text-sm font-bold uppercase tracking-wider text-blue-600 truncate">SWIMMING POOL RANCHI </h1>
            </div>
            <div class="flex-1 px-4 py-6 space-y-1 overflow-y-auto text-sm">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-3">Menu</p>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                    <i class="fa-solid fa-gauge mr-3 w-5"></i> Dashboard
                </a>

                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2 px-3">1. Frontend
                    Control</p>
                <a href="{{ route('admin.banners') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.banners') ? 'bg-blue-50 text-blue-600 font-medium' : 'hover:bg-gray-100 text-gray-600' }}">
                    <i class="fa-solid fa-image mr-3 w-5"></i> Banner
                </a>
                <a href="{{ route('admin.about') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                    <i class="fa-solid fa-address-card mr-3 w-5"></i> About Us
                </a>

                <a href="{{ route('admin.blogs.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.blogs.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-blog"></i>
                    <span>Manage Blogs</span>
                </a>

                <a href="{{ route('admin.contact') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.contact') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-address-book"></i>
                    <span>Contact Settings</span>
                </a>

                <a href="{{ route('admin.testimonials.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.testimonials.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-comments"></i>
                    <span>Feedbacks / Testimonials</span>
                </a>
                <a href="{{ route('admin.services.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition{{ request()->routeIs('admin.services.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-screwdriver-wrench text-lg"></i>
                    <span>Services</span>
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.products.*') ?'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-box text-lg"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.why-work-with-us.edit') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.why-work-with-us.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-100 text-gray-600' }}">
                    <i class="fa-solid fa-users mr-3 w-5"></i> Why Work With Us
                </a>
                <a href="{{ route('admin.settings') }}"
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition
                {{ request()->routeIs('admin.settings') ? 'bg-blue-50 text-blue-600 font-medium' : 'hover:bg-gray-100 text-gray-600' }}">
                    <i class="fa-solid fa-sliders mr-3 w-5"></i> Web Control
                </a>

                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2 px-3">2. Galleries</p>

                <a href="{{ route('admin.gallery.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.gallery.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-images w-5"></i>
                    <span>Manage Gallery</span>
                </a>

                <a href="{{ route('admin.videos.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.videos.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-video w-5"></i>
                    <span>Manage Videos</span>
                </a>

                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2 px-3">3. User Queries
                </p>

                <a href="{{ route('admin.inquiries.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('admin.inquiries.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-inbox"></i>
                    <span>Contact Us Leads</span>
                </a>

                    <a href="/" target="_blank"
                        class="flex items-center px-3 py-2.5 rounded-lg hover:bg-gray-100 text-gray-600 transition mt-6 border-t pt-4">
                        <i class="fa-solid fa-globe mr-3 w-5"></i> Visit Website
                    </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex flex-col flex-1 overflow-y-auto">

            <!-- Common Header -->
            <header class="flex items-center justify-between h-20 px-6 bg-white border-b border-gray-200">
                <div class="flex items-center space-x-4">
                    <span class="text-base font-semibold text-gray-800">Welcome, Admin</span>
                </div>
                <div class="flex items-center space-x-4 text-gray-600">
                    <div
                        class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">
                            Sign Out
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Specific Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/admin-file-compression.js') }}" defer></script>
</body>

</html>