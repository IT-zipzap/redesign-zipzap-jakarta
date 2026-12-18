    <section class="bg-white pb-16 lg:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-[2rem] bg-gradient-to-r from-brand-red via-brand-red to-brand-darkRed px-6 py-7 shadow-red-glow sm:px-10 sm:py-8">
                <img width="1152" height="864" src="{{ asset('assets/images/panduan-ukuran/cta-konsultasi-ukuran-zipzap.webp') }}"
                    alt="Tim konsultan ukuran ZIPZAP"
                    class="pointer-events-none absolute bottom-0 z-10 hidden w-auto select-none object-contain object-bottom sm:block"
                    style="height: 260px; left: -4.5rem;"
                    loading="lazy" decoding="async">
                <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>

                <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-6">
                        <div class="hidden w-28 shrink-0 sm:block lg:w-32" aria-hidden="true"></div>
                        <div class="max-w-xl">
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">Masih Ragu Menentukan Ukuran?</h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                        <p class="mt-2 text-sm leading-relaxed text-red-50">
                            Tim ZIPZAP siap membantu rekomendasi ukuran sesuai kebutuhan tim Anda.
                        </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 lg:border-l lg:border-white/25 lg:pl-6">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-brand-red shadow-sm transition-colors hover:bg-red-50">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            Konsultasi Ukuran
                        </a>
                        <a href="{{ route('pages.kontak') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-white/50 bg-white/10 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white transition-colors hover:bg-white/20">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
