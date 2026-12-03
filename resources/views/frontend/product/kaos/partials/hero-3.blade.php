@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }

    $heroCards = [
        [
            'src' => asset('storage/site-assets/about-hero-workshop.webp'),
            'alt' => 'Workshop Konveksi Kaos',
            'rotate' => -22,
            'x' => -240,
            'z' => 10,
        ],
        [
            'src' => asset('storage/site-assets/folded-polo-stack.jpg'),
            'alt' => 'Hasil Produksi Kaos & Polo',
            'rotate' => -11,
            'x' => -120,
            'z' => 20,
        ],
        [
            'src' => asset('storage/site-assets/kaos-hero-circle.webp'),
            'alt' => 'Kaos Custom Zipzap',
            'rotate' => 0,
            'x' => 0,
            'z' => 30,
        ],
        [
            'src' => asset('storage/site-assets/about-hero-team.webp'),
            'alt' => 'Tim Produksi Zipzap',
            'rotate' => 11,
            'x' => 120,
            'z' => 20,
        ],
        [
            'src' => asset('storage/site-assets/cotton_combed_fabric.webp'),
            'alt' => 'Bahan Cotton Combed',
            'rotate' => 22,
            'x' => 240,
            'z' => 10,
        ],
    ];
@endphp

<section id="kaos-hero-3" class="w-full bg-slate-50/70 pt-28 pb-0 overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center">

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] max-w-2xl leading-[1.12] tracking-tight">
            Produksi <span class="italic text-brand-red">Kaos Custom</span><br>
            Siap Tampil Maksimal
        </h1>

        <p class="mt-5 text-sm sm:text-base text-gray-600 max-w-md leading-relaxed">
            Pesan kaos oblong, kaos event, hingga seragam perusahaan dengan bahan cotton combed premium dan jahitan presisi.
        </p>

        <div class="mt-8">
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Zipzap, saya ingin pesan kaos custom.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2.5 rounded-full bg-brand-red px-8 py-3.5 text-sm font-bold text-white shadow-red-glow transition-all hover:bg-brand-darkRed hover:-translate-y-0.5">
                <span>Pesan Sekarang</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- Fanned 5-Card Deck -->
        <div class="relative mt-12 flex items-end justify-center w-full" style="height: 360px;">
            @foreach ($heroCards as $card)
                <div class="absolute bottom-0 origin-bottom transition-transform duration-300 hover:-translate-y-3"
                     style="transform: translateX({{ $card['x'] }}px) rotate({{ $card['rotate'] }}deg); z-index: {{ $card['z'] }};">
                    <div class="overflow-hidden rounded-2xl shadow-xl border-4 border-white bg-white"
                         style="width: 210px; height: 300px;">
                        <img src="{{ $card['src'] }}"
                             alt="{{ $card['alt'] }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
