@php
    $badge = $badge ?? 'Katalog Produk';
    $heading = $heading ?? 'Produk Konveksi Custom yang';
    $headingAccent = $headingAccent ?? 'Rapi & Tepat Waktu';
    $lines = $lines ?? [];
    $ctaLabel = $ctaLabel ?? 'Jelajahi Katalog';
    $ctaHref = $ctaHref ?? '#katalog-produk';
    $waUrl = $waUrl ?? 'https://wa.me/6281911377827';
    $topImages = $topImages ?? [];
    $bottomImages = $bottomImages ?? [];
    $imageAlt = $imageAlt ?? 'Produk konveksi Zip Zap';
    $speed = $speed ?? '30s';
@endphp

<style>
    .hero-marquee {
        --gap: 1rem;
        --duration: 30s;
        overflow: hidden;
    }
    .hero-marquee-track {
        display: flex;
        gap: var(--gap);
        width: max-content;
    }
    .hero-marquee-strip {
        display: flex;
        flex-shrink: 0;
        gap: var(--gap);
        width: max-content;
        animation: hero-marquee-scroll var(--duration) linear infinite;
    }
    .hero-marquee-reverse .hero-marquee-strip {
        animation-direction: reverse;
    }
    .hero-marquee:hover .hero-marquee-strip {
        animation-play-state: paused;
    }
    @keyframes hero-marquee-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(calc(-100% - var(--gap))); }
    }
    @media (prefers-reduced-motion: reduce) {
        .hero-marquee-strip { animation: none; }
    }
</style>

<section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">
    <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-[#b91c1c]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/4 h-56 w-56 rounded-full bg-[#0a0a0a]/5 blur-3xl"></div>

    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div class="space-y-6">
                <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-[#b91c1c] bg-red-50 border border-red-100 px-4 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#b91c1c] animate-pulse"></span> {{ $badge }}
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-[#0a0a0a]">
                    {{ $heading }} <span class="text-[#b91c1c]">{{ $headingAccent }}</span>
                </h1>

                @if (!empty($lines))
                    <div class="space-y-1 text-gray-600">
                        @foreach ($lines as $line)
                            <p class="text-base sm:text-lg">{{ $line }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-brand-red px-6 py-3.5 text-sm font-bold text-white shadow-red-glow transition-all hover:bg-brand-darkRed hover:-translate-y-0.5">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Konsultasi via WhatsApp</span>
                    </a>
                    <a href="{{ $ctaHref }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-gray-900 bg-white px-6 py-3 text-sm font-bold text-gray-900 transition-all hover:bg-gray-900 hover:text-white">
                        <span>{{ $ctaLabel }}</span>
                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-900 text-white text-[10px]">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </a>
                </div>
            </div>

            <div class="space-y-4 overflow-hidden">
                @foreach ([['images' => $topImages, 'reverse' => true], ['images' => $bottomImages, 'reverse' => false]] as $row)
                    <div class="hero-marquee {{ $row['reverse'] ? 'hero-marquee-reverse' : '' }}" style="--duration: {{ $speed }};">
                        <div class="hero-marquee-track">
                            @for ($pass = 0; $pass < 2; $pass++)
                                <div class="hero-marquee-strip" @if ($pass === 1) aria-hidden="true" @endif>
                                    @foreach ($row['images'] as $src)
                                        <div class="relative h-44 w-44 sm:h-48 sm:w-48 shrink-0 overflow-hidden rounded-2xl border border-gray-200/80 bg-gray-100 shadow-sm">
                                            <img loading="eager" src="{{ $src }}" alt="{{ $pass === 0 ? $imageAlt : '' }}" fetchpriority="high" draggable="false" class="h-full w-full object-cover object-top">
                                        </div>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';

        document.querySelectorAll('[data-scramble]').forEach(function (btn) {
            var original = btn.dataset.scramble;
            var running = false;

            btn.addEventListener('mouseenter', function () {
                if (running) return;
                running = true;

                var iteration = 0;
                var timer = setInterval(function () {
                    btn.textContent = original.split('').map(function (char, index) {
                        if (char === ' ') return ' ';
                        return index < iteration ? original[index] : chars[Math.floor(Math.random() * chars.length)];
                    }).join('');

                    if (iteration >= original.length) {
                        clearInterval(timer);
                        btn.textContent = original;
                        running = false;
                    }

                    iteration += 1 / 3;
                }, 30);
            });
        });
    })();
</script>
