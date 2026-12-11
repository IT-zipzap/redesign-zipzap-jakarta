@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waText = 'Halo Zip Zap Konveksi, saya tertarik bergabung dengan tim ZIPZAP. Mohon informasi lowongan dan cara melamar.';
    $recruitmentUrl = 'https://zipzap.co.id/recruitment/';
@endphp

<section class="bg-white pb-16 sm:pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="background: linear-gradient(135deg, #610509 0%, #4A0000 55%, #240000 100%);" class="relative overflow-hidden rounded-3xl px-6 py-8 sm:px-10 sm:py-12 shadow-2xl border border-white/10">
            <div class="pointer-events-none absolute -top-24 -right-12 h-64 w-64 rounded-full bg-brand-red/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-12 h-64 w-64 rounded-full bg-red-500/15 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.4) 1px, transparent 1px); background-size: 20px 20px;"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
                <div class="flex-1 min-w-0 max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white leading-tight">
                        Siap Memulai Perjalanan Karirmu Bersama ZIPZAP?
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-red-100/90 leading-relaxed">
                        Bergabunglah bersama tim profesional kami di industri garmen &amp; konveksi modern dengan lingkungan kerja yang suportif dan berkembang.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0 w-full sm:w-auto lg:w-60">
                    <a href="https://zipzap.co.id/careerr/" target="_blank" rel="noopener noreferrer"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-brand-red shadow-lg hover:bg-red-50 transition-all">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        Lamar Sekarang
                    </a>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waText) }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 backdrop-blur-xs px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-white/20 transition-all">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
