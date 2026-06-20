<!-- Trusted By Section (Full-Width Bar) -->
<section class="w-full bg-slate-50/80 border-y border-slate-100/50 py-6 -mt-10 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 overflow-hidden">
        <p class="text-center text-[15px] font-black text-slate-500 uppercase tracking-[0.3em] mb-5">
            Telah dipercaya oleh:
        </p>

        <style>
            @@keyframes scroll-left {
                from {
                    transform: translateX(0);
                }

                to {
                    transform: translateX(calc(-100% - 4rem));
                }
            }

            .marquee-track {
                display: flex;
                gap: 4rem;
                user-select: none;
            }

            .marquee-group {
                display: flex;
                align-items: center;
                gap: 4rem;
                flex-shrink: 0;
                animation: scroll-left 40s linear infinite;
            }

            .marquee-track:hover .marquee-group {
                animation-play-state: paused;
            }

            .marquee-track-logos img {
                filter: grayscale(100%);
                opacity: 0.4;
                transition: all 0.4s ease;
                cursor: pointer;
            }

            .marquee-track-logos img:hover {
                filter: grayscale(0%);
                opacity: 0.8;
                transform: scale(1.1);
            }
        </style>

        <!-- Marquee Container -->
        <div class="relative mt-6">
            <div class="marquee-track marquee-track-logos">
                <!-- Group 1 -->
                <div class="marquee-group">
                    @foreach ($clients as $client)
                        <img src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                            class="h-7 w-auto min-w-[70px] object-contain" 
                            width="100" height="28"
                            loading="lazy" decoding="async"
                            draggable="false">
                    @endforeach
                    {{-- Duplicate for smooth loop if too few clients --}}
                    @if (count($clients) < 10)
                        @foreach ($clients as $client)
                            <img src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                                class="h-7 w-auto min-w-[70px] object-contain" 
                                width="100" height="28"
                                loading="lazy" decoding="async"
                                draggable="false">
                        @endforeach
                    @endif
                </div>
                <!-- Group 2 (cloned) -->
                <div class="marquee-group" aria-hidden="true">
                    @foreach ($clients as $client)
                        <img src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                            class="h-7 w-auto min-w-[70px] object-contain" 
                            width="100" height="28"
                            loading="lazy" decoding="async"
                            draggable="false">
                    @endforeach
                    @if (count($clients) < 10)
                        @foreach ($clients as $client)
                            <img src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                                class="h-7 w-auto min-w-[70px] object-contain" 
                                width="100" height="28"
                                loading="lazy" decoding="async"
                                draggable="false">
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
