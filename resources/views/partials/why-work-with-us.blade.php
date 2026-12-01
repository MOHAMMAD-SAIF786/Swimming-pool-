@php
    $sectionData = $whyWorkWithUs ?? \App\Models\WhyWorkWithUs::first();

    $label   = $sectionData->section_label ?? 'WHY WORK WITH US';
    $heading = $sectionData->heading ?? 'Why Choose Us';
    $cards   = (!empty($sectionData?->cards) && is_array($sectionData->cards))
        ? $sectionData->cards
        : [
            ['icon' => 'award', 'title' => 'Premium Quality', 'description' => 'Robust materials engineered for longest durability.'],
            ['icon' => 'wrench', 'title' => 'Expert Installation', 'description' => 'Trained technical engineers for hassle-free setups.'],
            ['icon' => 'tag', 'title' => 'Best Pricing', 'description' => 'Direct manufacturer rates without middleman margins.'],
            ['icon' => 'headset', 'title' => 'Dedicated Support', 'description' => 'Quick maintenance response & replacement parts.'],
        ];
@endphp

<section class="w-full bg-[#16368a] py-14 px-4 sm:px-8 text-white">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10">
            <p class="text-[11px] sm:text-xs font-semibold tracking-[0.2em] uppercase text-sky-200 mb-2">
                {{ $label }}
            </p>
            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
                {{ $heading }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($cards as $card)
                @php $iconKey = $card['icon'] ?? 'award'; @endphp
                <div class="bg-[#1b43a8]/90 hover:bg-[#1e49b5] border border-white/15 rounded-xl px-6 py-8 text-center transition duration-200 shadow-sm flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-white text-[#1b43a8] flex items-center justify-center mb-4 shadow-sm">
                        @if($iconKey === 'wrench')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                            </svg>
                        @elseif($iconKey === 'tag')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M3 11l9 9 9-9-9-9H3v9z"/>
                            </svg>
                        @elseif($iconKey === 'headset')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 18v-6a9 9 0 0118 0v6M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3v5zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3v5z"/>
                            </svg>
                        @elseif($iconKey === 'shield')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.5 9-7 9s-7-4-7-9V7l7-4z"/>
                            </svg>
                        @elseif($iconKey === 'clock')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/>
                            </svg>
                        @endif
                    </div>

                    <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">
                        {{ $card['title'] ?? '' }}
                    </h3>

                    <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                        {{ $card['description'] ?? '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>