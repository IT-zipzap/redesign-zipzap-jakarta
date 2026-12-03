@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waText = 'Halo Zip Zap Konveksi, saya tertarik bergabung dengan tim ZIPZAP. Mohon informasi lowongan dan cara melamar.';
@endphp

<section class="bg-white pb-16 sm:pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#4A0000] to-[#2D0000] px-6 py-8 sm:px-10 sm:py-10">
            <div class="pointer-events-none absolute -top-20 -right-10 h-56 w-56 rounded-full bg-red-500/20 blur-3xl"></div>
            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Siap Memulai Perjalanan Karirmu Bersama ZIPZAP?
                </h2>
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waText) }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#b91c1c] px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-white hover:text-[#0a0a0a] transition-colors">
                    JOIN ZIPZAP TEAMS <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</section>
