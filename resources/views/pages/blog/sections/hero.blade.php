@php
    $heroSlides = collect($heroSlides ?? []);
    if ($heroSlides->isEmpty()) {
        $heroSlides = collect([(object) [
            'image' => 'gambar_per_menu/blog/blog-hero.webp',
            'alt' => 'Blog & Edukasi ZIPZAP',
        ]]);
    }
    $slideCount = $heroSlides->count();
@endphp

@push('css')
<style>
</style>
@endpush

<!-- ==================== 1. BLOG HERO SECTION ==================== -->
<section class="bg-white pt-24 pb-10 sm:pt-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-[#FDF1F1] ring-1 ring-black/5 lg:h-[480px]">
            <div class="grid h-full md:grid-cols-[55%_45%]">
                {{-- KONTEN STATIS --}}
                <div class="relative flex flex-col justify-center px-6 py-9 sm:px-10 md:py-6 lg:px-12">
                    <div class="pointer-events-none absolute -left-20 bottom-0 h-56 w-56 rotate-12 rounded-[2.5rem] bg-rose-100/80"></div>
                    <div class="pointer-events-none absolute -left-8 -top-12 h-40 w-24 -rotate-12 rounded-[2rem] bg-rose-100/60"></div>

                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-3 text-[11px] font-extrabold uppercase tracking-[0.22em] text-brand-red">
                            <span class="h-[2px] w-8 rounded-full bg-brand-red"></span>
                            Blog &amp; Edukasi Zipzap
                        </span>
                        <h1 class="mt-4 text-3xl font-extrabold leading-[1.08] tracking-tight text-gray-900 sm:text-4xl md:mt-3 md:text-[32px] lg:text-5xl">
                            Blog &amp; Edukasi
                            <span class="block text-brand-red">Seputar Konveksi &amp; Seragam</span>
                        </h1>
                        <p class="mt-4 max-w-md text-sm leading-relaxed text-gray-600 sm:text-base md:mt-3 md:text-sm lg:text-base">
                            Temukan berbagai artikel, tips, inspirasi desain, panduan bahan, serta informasi seputar produksi seragam di ZIPZAP.
                        </p>
                        <a href="#daftar-bacaan"
                            class="mt-6 inline-flex items-center gap-2.5 rounded-full bg-brand-red px-6 py-3 text-xs font-extrabold text-white shadow-lg shadow-red-500/20 transition hover:bg-brand-darkRed md:mt-5">
                            Jelajahi Artikel
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                </div>

                {{-- CAROUSEL GAMBAR --}}
                <div class="relative">
                    <div class="blog-hero-media relative h-[280px] overflow-hidden sm:h-[360px] md:h-[400px] lg:h-full"
                        x-data="{
                            active: 0,
                            count: {{ $slideCount }},
                            timer: null,
                            paused: false,
                            start() {
                                if (this.count < 2) return;
                                this.stop();
                                this.timer = setInterval(() => { this.active = (this.active + 1) % this.count; }, 5000);
                            },
                            stop() {
                                if (this.timer) { clearInterval(this.timer); this.timer = null; }
                            },
                            go(i) {
                                this.active = i;
                                this.stop();
                                if (!this.paused) this.start();
                            },
                            prev() { this.go((this.active - 1 + this.count) % this.count); },
                            next() { this.go((this.active + 1) % this.count); },
                            pause() { this.paused = true; this.stop(); },
                            resume() { this.paused = false; this.start(); }
                        }"
                        x-init="start()"
                        @mouseenter="pause()" @mouseleave="resume()"
                        @focusin="pause()" @focusout="resume()">

                        @foreach($heroSlides as $i => $slide)
                            <img src="{{ asset('storage/' . $slide->image) }}"
                                alt="{{ $slide->alt ?: 'Blog & Edukasi ZIPZAP' }}"
                                class="absolute inset-0 h-full w-full object-cover object-center transition-opacity duration-[600ms] ease-in-out"
                                style="opacity: {{ $i === 0 ? 1 : 0 }}"
                                :style="'opacity:' + (active === {{ $i }} ? 1 : 0)"
                                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                @if($i === 0) fetchpriority="high" @endif
                                decoding="async">
                        @endforeach

                        @if($slideCount > 1)
                            <div class="absolute bottom-4 left-4 flex items-center gap-1.5 rounded-full bg-black/20 px-3 py-2 backdrop-blur-sm">
                                @foreach($heroSlides as $i => $slide)
                                    <button type="button" @click="go({{ $i }})"
                                        :aria-current="active === {{ $i }} ? 'true' : 'false'"
                                        aria-label="Tampilkan gambar {{ $i + 1 }}"
                                        class="h-2 rounded-full transition-all"
                                        :class="active === {{ $i }} ? 'w-5 bg-white' : 'w-2 bg-white/60 hover:bg-white'"></button>
                                @endforeach
                            </div>
                            <div class="absolute bottom-4 right-4 flex items-center gap-2">
                                <button type="button" @click="prev()" aria-label="Gambar sebelumnya"
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-900 shadow transition hover:bg-white">
                                    <i class="fa-solid fa-chevron-left text-xs"></i>
                                </button>
                                <button type="button" @click="next()" aria-label="Gambar berikutnya"
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-900 shadow transition hover:bg-white">
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </button>
                            </div>
                            <p class="sr-only" aria-live="polite" x-text="'Gambar ' + (active + 1) + ' dari {{ $slideCount }}'"></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- PILIHAN ARTIKEL --}}
        <div class="mt-8 sm:mt-10">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <h2 class="text-xl font-extrabold tracking-tight text-gray-900 sm:text-2xl">Pilihan Artikel</h2>
                    <span class="hidden h-5 w-px bg-gray-200 sm:block"></span>
                    <p class="text-xs text-gray-500 sm:text-sm">Artikel terbaru dan rekomendasi dari ZIPZAP untuk kebutuhan seragam Anda.</p>
                </div>
                <a href="#daftar-bacaan" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-brand-red transition hover:text-brand-darkRed">
                    Lihat Semua Artikel
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            @if($featuredArticles->isNotEmpty())
                <div class="mt-5 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-2 sm:grid sm:grid-cols-2 sm:overflow-visible sm:pb-0 lg:grid-cols-4">
                    @foreach($featuredArticles as $post)
                        <a href="{{ route('blog.detail', $post->slug) }}"
                            class="group flex min-w-[85%] snap-start gap-3 rounded-2xl border border-gray-200 bg-white p-2.5 transition hover:border-brand-red hover:shadow-md sm:min-w-0 sm:p-3">
                            <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-slate-100 xl:h-24 xl:w-24">
                                <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('storage/site-assets/kaos1.webp') }}"
                                    alt="{{ $post->image_alt ?: $post->title }}"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy">
                            </div>
                            <div class="flex min-w-0 flex-1 flex-col">
                                <span class="text-[10px] font-extrabold uppercase tracking-wide text-brand-red">{{ $post->category }}</span>
                                <h3 class="mt-1 text-[13px] font-extrabold leading-snug text-gray-900 line-clamp-2 transition-colors group-hover:text-brand-red xl:text-sm">{{ $post->title }}</h3>
                                <div class="mt-auto flex items-center justify-between gap-2 pt-2 text-[10px] text-gray-500 xl:text-[11px]">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <i class="fa-regular fa-calendar text-gray-400"></i>
                                        {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                                    </span>
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-red-200 text-brand-red transition-colors group-hover:bg-brand-red group-hover:text-white xl:h-7 xl:w-7">
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
