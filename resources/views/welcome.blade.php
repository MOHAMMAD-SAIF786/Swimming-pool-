@extends('layouts.app')

<!-- Meta tags for SEO -->
@section('title', 'Swimming Pool Contractor in Ranchi | Ready Made Swimming Pool')
@section('meta_description', 'Trusted Readymade & FRP Swimming Pool Contractor in Ranchi, Jharkhand & Bihar. Custom fiberglass, rooftop & inground pool installation, filtration & maintenance.')
@section('og_title', 'Ready Made Swimming Pool')

@section('head')
    @if(isset($banners) && $banners->isNotEmpty())
        @php
            $firstBanner = $banners->first();
        @endphp
        @if($firstBanner->type !== 'video' && !empty($firstBanner->image))
            <link rel="preload" as="image" href="{{ \App\Support\Media::url($firstBanner->image) }}" fetchpriority="high">
        @endif
    @endif
@endsection

@section('content')

<!-- 1. Hero Banner Section -->
@if(isset($banners) && count($banners) > 0)
<section class="relative bg-gray-900 text-white overflow-hidden min-h-[480px] flex items-center" x-data="{
        activeSlide: 0,
        total: {{ count($banners) }},
        timer: null,
        playbackId: 0,
        videoReadyCancel: null,
        maxVideoDuration: 60000,
        videoReadyTimeout: 8000,
        playFailureDelay: 1500,
        videoPlayFailed: false,
        clearTimer() {
            if (this.timer !== null) {
                clearTimeout(this.timer);
                this.timer = null;
            }
        },
        cancelVideoReadyWait() {
            if (this.videoReadyCancel !== null) this.videoReadyCancel();
        },
        stopSlideTasks() {
            this.playbackId += 1;
            this.clearTimer();
            this.cancelVideoReadyWait();
        },
        isActivePlayback(index, playbackId) {
            return this.activeSlide === index && this.playbackId === playbackId;
        },
        nextSlide() {
            this.stopSlideTasks();
            this.activeSlide = (this.activeSlide + 1) % this.total;
            this.$nextTick(() => this.runSlide());
        },
        goToSlide(index) {
            if (index === this.activeSlide) return;
            this.stopSlideTasks();
            this.activeSlide = index;
            this.$nextTick(() => this.runSlide());
        },
        advanceVideo(index) {
            if (this.activeSlide === index) this.nextSlide();
        },
        scheduleVideoFallback(video, index, playbackId) {
            this.clearTimer();
            const duration = Number.isFinite(video.duration) ? video.duration * 1000 : 0;
            const delay = duration > 0
                ? Math.min(Math.max(duration + 1500, 5000), this.maxVideoDuration)
                : this.maxVideoDuration;
            this.timer = setTimeout(() => {
                this.timer = null;
                if (this.isActivePlayback(index, playbackId)) this.advanceVideo(index);
            }, delay);
        },
        handleVideoMetadata(index, video) {
            if (this.activeSlide === index && !this.videoPlayFailed) {
                this.scheduleVideoFallback(video, index, this.playbackId);
            }
        },
        waitForVideoReady(video, index, playbackId, waitForSeek, waitForData) {
            if (video.readyState >= 2 && !video.ended && !video.seeking && !waitForSeek && !waitForData) {
                return Promise.resolve(true);
            }

            return new Promise((resolve, reject) => {
                let settled = false;
                let timeout = null;
                let seekComplete = !waitForSeek;
                let dataReady = !waitForData && video.readyState >= 2;

                const cleanup = () => {
                    video.removeEventListener('loadeddata', handleDataReady);
                    video.removeEventListener('canplay', handleDataReady);
                    video.removeEventListener('seeked', handleSeeked);
                    video.removeEventListener('error', handleError);
                    if (timeout !== null) clearTimeout(timeout);
                    if (this.videoReadyCancel === cancel) this.videoReadyCancel = null;
                };
                const finish = (ready, error = null) => {
                    if (settled) return;
                    settled = true;
                    cleanup();
                    if (error) reject(error);
                    else resolve(ready);
                };
                const tryFinish = () => {
                    if (!this.isActivePlayback(index, playbackId)) return finish(false);
                    if (video.readyState >= 2 && !video.ended && !video.seeking && seekComplete && dataReady) {
                        finish(true);
                    }
                };
                const handleDataReady = () => {
                    if (video.readyState >= 2) dataReady = true;
                    tryFinish();
                };
                const handleSeeked = () => {
                    seekComplete = true;
                    tryFinish();
                };
                const handleError = () => finish(false, new Error('Hero video could not be loaded'));
                const cancel = () => finish(false);

                this.videoReadyCancel = cancel;
                video.addEventListener('loadeddata', handleDataReady);
                video.addEventListener('canplay', handleDataReady);
                video.addEventListener('seeked', handleSeeked);
                video.addEventListener('error', handleError);
                timeout = setTimeout(
                    () => finish(false, new Error('Hero video readiness timed out')),
                    this.videoReadyTimeout
                );
                tryFinish();
            });
        },
        startVideo(video, index, playbackId) {
            this.videoPlayFailed = false;
            video.muted = true;
            video.autoplay = true;
            video.playsInline = true;
            video.loop = false;

            const needsReload = video.readyState < 2
                || video.ended
                || video.networkState === HTMLMediaElement.NETWORK_NO_SOURCE;
            const needsSeek = !needsReload && video.currentTime !== 0;
            if (video.readyState > 0 && video.currentTime !== 0) video.currentTime = 0;

            const ready = needsReload || needsSeek
                ? this.waitForVideoReady(video, index, playbackId, needsSeek, needsReload)
                : Promise.resolve(true);
            if (needsReload) video.load();

            this.scheduleVideoFallback(video, index, playbackId);
            ready.then((canPlay) => {
                if (!canPlay || this.videoPlayFailed || !this.isActivePlayback(index, playbackId)) return;
                const playPromise = video.play();
                if (playPromise !== undefined) {
                    playPromise.catch(() => this.handleVideoFailure(index, playbackId));
                }
            }).catch(() => this.handleVideoFailure(index, playbackId));
        },
        handleVideoFailure(index, playbackId) {
            if (this.videoPlayFailed || !this.isActivePlayback(index, playbackId)) return;
            this.videoPlayFailed = true;
            this.clearTimer();
            this.timer = setTimeout(() => {
                this.timer = null;
                if (this.isActivePlayback(index, playbackId)) this.advanceVideo(index);
            }, this.playFailureDelay);
        },
        runSlide() {
            this.stopSlideTasks();
            const playbackId = this.playbackId;

            const slides = this.$el.querySelectorAll('[data-banner-slide]');
            slides.forEach((slide, idx) => {
                const vid = slide.querySelector('video');
                if (vid && idx !== this.activeSlide) {
                    vid.pause();
                    if (vid.readyState > 0) {
                        vid.currentTime = 0;
                    }
                }
            });

            const currentSlide = slides[this.activeSlide];
            const video = currentSlide ? currentSlide.querySelector('video') : null;

            if (video) {
                this.startVideo(video, this.activeSlide, playbackId);
            } else if (this.total > 1) {
                this.videoPlayFailed = false;
                this.timer = setTimeout(() => {
                    this.timer = null;
                    this.nextSlide();
                }, 5000);
            }
        }
    }" x-init="$nextTick(() => runSlide())">

    @foreach($banners as $index => $banner)
    <div data-banner-slide class="absolute inset-0 w-full h-full transition-opacity duration-1000"
        x-show="activeSlide === {{ $index }}" x-cloak
        x-transition:enter="transition-opacity ease-in-out duration-700"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in-out duration-700"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        @if(!empty($banner->image))
        @if($banner->type === 'video')
        <div class="absolute inset-0 overflow-hidden flex items-center justify-center bg-black">
            <video src="{{ \App\Support\Media::url($banner->image) }}" autoplay muted playsinline preload="auto"
                poster="{{ $videoPoster }}"
                @ended="advanceVideo({{ $index }})"
                @loadedmetadata="handleVideoMetadata({{ $index }}, $event.target)"
                x-on:error="handleVideoFailure({{ $index }}, playbackId)"
                class="w-full h-full object-cover opacity-55">
            </video>
        </div>
        @else
        <img src="{{ \App\Support\Media::url($banner->image) }}"
            alt="{{ $banner->title ?: 'Swimming pool banner' }}"
            loading="{{ $index === 0 ? 'eager' : 'lazy' }}" decoding="async"
            @if($index === 0) fetchpriority="high" @endif
            width="1920" height="1080"
            class="absolute inset-0 w-full h-full object-cover object-center opacity-55">
        @endif
        @endif

        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/45 to-black/75"></div>

        <div class="relative container mx-auto px-6 py-24 md:py-32 text-center z-10">
            @if(!empty($banner->subtitle))
            <span
                class="inline-block bg-white/10 text-gray-200 border border-white/20 text-[11px] md:text-xs px-3.5 py-1 rounded-full font-medium tracking-wider uppercase mb-3">
                {{ $banner->subtitle }}
            </span>
            @endif

            @if(!empty($banner->title))
                @if($index === $primaryHeadingIndex)
                    <h1 class="text-2xl sm:text-4xl md:text-5xl font-semibold tracking-tight leading-snug max-w-4xl mx-auto mb-4 text-white/95">
                        {{ $banner->title }}
                    </h1>
                @else
                    <h2 class="text-2xl sm:text-4xl md:text-5xl font-semibold tracking-tight leading-snug max-w-4xl mx-auto mb-4 text-white/95">
                        {{ $banner->title }}
                    </h2>
                @endif
            @endif

            @if(!empty($banner->description))
            <p class="text-base md:text-lg font-normal text-gray-200/90 max-w-2xl mx-auto mb-7 leading-relaxed">
                {{ $banner->description }}
            </p>
            @endif
        </div>
    </div>
    @endforeach

    @if(count($banners) > 1)
    <!-- Slider Dots Navigation -->
    <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-2 z-20">
        <template x-for="i in total" :key="i">
            <button @click="goToSlide(i - 1)" class="w-2.5 h-2.5 rounded-full transition-all"
                :class="activeSlide === (i - 1) ? 'bg-white w-6' : 'bg-white/40'"></button>
        </template>
    </div>
    @endif
</section>
@if($primaryHeadingIndex === false)
<section class="bg-[#0b2545] text-white py-10 px-6 text-center">
    <h1 class="text-3xl md:text-4xl font-bold">Swimming Pool Construction in Ranchi</h1>
</section>
@endif
@else
<section class="bg-[#0b2545] text-white py-10 px-6 text-center">
    <h1 class="text-3xl md:text-4xl font-bold">Swimming Pool Construction in Ranchi</h1>
</section>
@endif

@if($featuredServices->count() > 0)
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredServices as $service)
            <a href="{{ route('services.show', $service->slug) }}"
                class="group relative h-64 md:h-72 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 block bg-gray-900">
                @if($service->image)
                <img src="{{ \App\Support\Media::url($service->image) }}" alt="{{ $service->title }}"
                    loading="lazy" decoding="async"
                    width="720" height="480"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full bg-slate-800 flex items-center justify-center text-gray-400 text-sm">
                    No Image
                </div>
                @endif

                <!-- Dark bottom gradient for readable text -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>

                <!-- Title & Short Description -->
                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                    <h2 class="text-lg md:text-xl font-bold leading-snug group-hover:text-sky-300 transition-colors">
                        {{ $service->title }}
                    </h2>
                    @if($service->description)
                    <p class="mt-1.5 text-xs md:text-sm text-gray-200 line-clamp-2 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 115) }}
                    </p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($featuredProducts->count() > 0)
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProducts as $product)
            <a href="{{ route('products.category', ['title' => $product->title]) }}"
                class="group relative h-64 md:h-72 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 block bg-gray-900">
                @if($product->image)
                <img src="{{ \App\Support\Media::url($product->image) }}" alt="{{ $product->title }}"
                    loading="lazy" decoding="async"
                    width="720" height="480"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full bg-slate-800 flex items-center justify-center text-gray-400 text-sm">
                    No Image
                </div>
                @endif

                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>

                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                    <h2 class="text-lg md:text-xl font-bold leading-snug group-hover:text-sky-300 transition-colors">
                        {{ $product->title }}
                    </h2>
                    @if($product->description)
                    <p class="mt-1.5 text-xs md:text-sm text-gray-200 line-clamp-2 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 115) }}
                    </p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 2. About Us Section -->
<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Left Image (Dynamic from Admin) -->
            <div class="relative">
                <img src="{{ !empty($about->image_top) ? \App\Support\Media::url($about->image_top) : 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=800&auto=format&fit=crop' }}"
                    alt="Swimming Pool Construction" loading="lazy" decoding="async"
                    width="800" height="560"
                    class="rounded-2xl shadow-2xl w-full h-[400px] object-cover">

                <div
                    class="absolute -bottom-6 -right-6 bg-blue-600 text-white p-6 rounded-2xl shadow-xl hidden sm:block">
                    <p class="text-4xl font-black">16+</p>
                    <p class="text-xs font-semibold uppercase tracking-wider">Years of Experience</p>
                </div>
            </div>

            <!-- Right Content (Dynamic from Admin) -->
            <div>
                <span class="text-blue-600 font-bold uppercase tracking-widest text-xs">
                    {{ $about->badge ?? 'Who We Are' }}
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-6">
                    {{ $about->title ?? 'Leading Swimming Pool & Water Treatment Manufacturers' }}
                </h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    {{ $about->description_1 ?? 'Ready Made Swimming Pool is a trusted name in design, construction, and
                    maintenance of high-quality swimming pools, commercial water treatment plants, and luxury fountain
                    systems.' }}
                </p>
                <p class="text-gray-600 leading-relaxed mb-6">
                    {{ $about->description_2 ?? 'We deliver turnkey solutions for residential complexes, hotels,
                    resorts, and commercial hubs with focus on durability, safety, and modern filtration technologies.'
                    }}
                </p>

                <div class="grid grid-cols-2 gap-4 border-t border-gray-100 pt-6">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-blue-600 text-xl"></i>
                        <span class="font-semibold text-gray-800 text-sm">ISO Certified Quality</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-blue-600 text-xl"></i>
                        <span class="font-semibold text-gray-800 text-sm">Pan India Services</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-blue-600 text-xl"></i>
                        <span class="font-semibold text-gray-800 text-sm">Turnkey Projects</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-blue-600 text-xl"></i>
                        <span class="font-semibold text-gray-800 text-sm">24/7 Support</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 5. Why Choose Us Section -->
@include('partials.why-work-with-us')


<!-- 6. Quick Enquiry Section -->
<section id="enquiry" class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto bg-gray-50 border border-gray-200 rounded-2xl p-8 md:p-12 shadow-xl">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Request A Quick Quote</h2>
                <p class="text-gray-600 text-sm mt-1">Fill out the form below and our engineering team will get back to
                    you within 24 hours.</p>
            </div>

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf
                <!-- Source hide kar ke track karenge ki lead Home page se aayi hai -->
                <input type="hidden" name="source" value="home_page">

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Your Name</label>
                    <input type="text" name="name" class="w-full border rounded-lg p-3 text-sm bg-white outline-none"
                        required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Email Address</label>
                        <input type="email" name="email"
                            class="w-full border rounded-lg p-3 text-sm bg-white outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Phone Number</label>
                        <input type="text" name="phone"
                            class="w-full border rounded-lg p-3 text-sm bg-white outline-none" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Your Message</label>
                    <textarea name="message" rows="3" class="w-full border rounded-lg p-3 text-sm bg-white outline-none"
                        required></textarea>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm transition">
                    Submit Inquiry
                </button>
            </form>
        </div>
    </div>
</section>
@endsection