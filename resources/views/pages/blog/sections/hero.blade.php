@php
    $featuredArticles = collect($featuredArticles ?? []);
    if ($featuredArticles->isNotEmpty()) {
        $slides = $featuredArticles->map(function ($post) {
            return (object) [
                'image' => $post->image ? asset('assets/images/' . $post->image) : asset('assets/images/blogs/konveksi-kaos-custom-zipzap-garment.webp'),
                'alt' => $post->image_alt ?: $post->title,
                'category' => $post->category ?: 'Blog & Edukasi Zipzap',
                'title' => $post->title,
                'excerpt' => \Illuminate\Support\Str::limit(
                    strip_tags($post->excerpt ?? $post->content ?? 'Temukan berbagai artikel, tips, inspirasi desain, panduan bahan, serta informasi seputar produksi seragam di ZIPZAP.'),
                    140
                ),
                'url' => route('blog.detail', $post->slug),
                'cta' => 'Baca Artikel',
            ];
        })->values();
    } else {
        $rawSlides = collect($heroSlides ?? []);
        if ($rawSlides->isEmpty()) {
            $rawSlides = collect([(object) [
                'image' => 'gambar_per_menu/blog/blog-hero.webp',
                'alt' => 'Blog & Edukasi ZIPZAP',
            ]]);
        }
        $slides = $rawSlides->map(function ($slide) {
            return (object) [
                'image' => asset('assets/images/' . $slide->image),
                'alt' => $slide->alt ?: 'Blog & Edukasi ZIPZAP',
                'category' => 'Blog & Edukasi Zipzap',
                'title' => 'Blog & Edukasi Seputar Konveksi & Seragam',
                'excerpt' => 'Temukan berbagai artikel, tips, inspirasi desain, panduan bahan, serta informasi seputar produksi seragam di ZIPZAP.',
                'url' => '#daftar-bacaan',
                'cta' => 'Jelajahi Artikel',
            ];
        })->values();
    }
    $slideCount = $slides->count();
@endphp

@push('css')
<style>
</style>
@endpush

<!-- ==================== 1. BLOG HERO SECTION ==================== -->
<section class="bg-white pt-24 pb-10 sm:pt-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative min-h-[380px] overflow-hidden rounded-3xl bg-[#FDF1F1] ring-1 ring-black/5 sm:min-h-[420px] lg:h-[480px]"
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

            {{-- BACKGROUND GAMBAR SLIDE (55% JELAS DI KANAN, 45% SAMAR DI KIRI) --}}
            <div class="absolute inset-0">
                @foreach($slides as $i => $slide)
                    <img alt="" loading="eager" fetchpriority="high" src="{{ $slide->image }}"
                        alt="{{ $slide->alt }}"
                        class="absolute inset-0 h-full w-full object-cover object-center transition-opacity duration-[600ms] ease-in-out"
                        style="opacity: {{ $i === 0 ? 1 : 0 }}"
                        :style="'opacity:' + (active === {{ $i }} ? 1 : 0)"
                        loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                        @if($i === 0) fetchpriority="high" @endif
                        decoding="async">
                @endforeach
                <div class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(90deg, rgba(253, 241, 241, 0.84) 0%, rgba(253, 241, 241, 0.78) 36%, rgba(253, 241, 241, 0.55) 45%, transparent 52%);"></div>
            </div>

            {{-- KONTEN DINAMIS SESUAI SLIDE --}}
            <div class="relative z-10 flex h-full min-h-[380px] w-full flex-col justify-center px-6 pt-10 pb-16 sm:min-h-[420px] sm:px-10 lg:min-h-0 lg:px-12" style="max-width: 540px;">
                @foreach($slides as $i => $slide)
                    <div x-show="active === {{ $i }}"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        @if($i !== 0) style="display: none;" @endif>
                        <span class="inline-flex items-center gap-3 text-[11px] font-extrabold uppercase tracking-[0.22em] text-brand-red">
                            <span class="h-[2px] w-8 rounded-full bg-brand-red"></span>
                            {{ $slide->category }}
                        </span>
                        <h1 class="mt-3 text-xl font-extrabold leading-snug tracking-tight text-gray-900 sm:text-2xl line-clamp-3">
                            {{ $slide->title }}
                        </h1>
                        <p class="mt-3 text-xs leading-relaxed text-gray-700 sm:text-sm line-clamp-2">
                            {{ $slide->excerpt }}
                        </p>
                        <a href="{{ $slide->url }}"
                            class="mt-5 inline-flex items-center gap-2.5 rounded-full bg-brand-red px-6 py-3 text-xs font-extrabold text-white shadow-lg shadow-red-500/20 transition hover:bg-brand-darkRed">
                            {{ $slide->cta }}
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                @endforeach
            </div>

            @if($slideCount > 1)
                <div class="absolute bottom-4 left-6 z-20 flex items-center gap-1.5 rounded-full bg-black/20 px-3 py-2 backdrop-blur-sm sm:left-10 lg:left-12">
                    @foreach($slides as $i => $slide)
                        <button type="button" @click="go({{ $i }})"
                            :aria-current="active === {{ $i }} ? 'true' : 'false'"
                            aria-label="Tampilkan slide {{ $i + 1 }}"
                            class="h-2 rounded-full transition-all"
                            :class="active === {{ $i }} ? 'w-5 bg-white' : 'w-2 bg-white/60 hover:bg-white'"></button>
                    @endforeach
                </div>
                <div class="absolute bottom-4 right-4 z-20 flex items-center gap-2 sm:right-6">
                    <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-900 shadow transition hover:bg-white">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button" @click="next()" aria-label="Slide berikutnya"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-900 shadow transition hover:bg-white">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>
                <p class="sr-only" aria-live="polite" x-text="'Slide ' + (active + 1) + ' dari {{ $slideCount }}'"></p>
            @endif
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
                                <img alt="" loading="eager" fetchpriority="high" src="{{ $post->image ? asset('assets/images/' . $post->image) : asset('assets/images/blogs/konveksi-kaos-custom-zipzap-garment.webp') }}"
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
