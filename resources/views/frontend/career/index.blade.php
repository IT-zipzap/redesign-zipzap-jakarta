@extends('layout.frontend')

@section('title', $settings['seo_career_title'] ?? 'Karir di Zipzap - Bergabung dengan Tim Konveksi Kreatif Kami')
@section('meta_description', $settings['seo_career_description'] ?? 'Cari lowongan kerja konveksi, bordir, dan mekanik terbaru di Zipzap Corporation Yogyakarta. #MungkinLoCocok kerja bareng tim kami!')


@push('css')
    <!-- Swiper.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        /* Swiper Linear Progress Bar */
        .swiper-progress-container {
            width: 200px;
            height: 4px;
            background: rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
            border-radius: 99px;
        }

        .swiper-progress-bar-el {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            background: #ffffff;
            transition: width 0.3s ease;
            width: 0%;
        }

        /* Dark Maroon Astra Style Background */
        .section-dark-maroon {
            background: #4A0000 !important;
            background: linear-gradient(135deg, #4A0000 0%, #2D0000 100%) !important;
        }

        .bg-dots-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }

        /* Swiper Fixes */
        .cultureSwiper {
            width: 100%;
        }

        .cultureSwiper .swiper-wrapper {
            display: flex !important;
        }

        .cultureSwiper .swiper-slide {
            width: 100% !important;
            flex-shrink: 0;
        }
    </style>
@endpush

@push('meta')
@php
    $currentUrl = url()->current();
    $careerListElements = [];
    foreach($careers as $index => $career) {
        $careerListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('career.show', $career->slug),
            'name' => strip_tags($career->title)
        ];
    }
    $schemaCareer = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $currentUrl . '#webpage',
                'url' => $currentUrl,
                'name' => 'Karir & Lowongan Kerja - Konveksi Jakarta',
                'description' => 'Temukan peluang karir dan daftar lowongan pekerjaan terbaru di Konveksi Jakarta.',
                'isPartOf' => [ '@id' => 'https://konveksijakarta.co.id/#website' ],
                'mainEntity' => [ '@id' => $currentUrl . '#itemlist' ]
            ],
            [
                '@type' => 'ItemList',
                '@id' => $currentUrl . '#itemlist',
                'itemListElement' => $careerListElements
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaCareer !!}
</script>
@endpush

@section('content')
    <!-- Hero Section (BCA Style - Red Theme - Tinggi & Ruang Vertikal Sama Persis dengan Beranda) -->
     <section class="relative w-full min-h-[85vh] lg:min-h-[750px] xl:min-h-[780px] flex items-center bg-slate-50 overflow-hidden pt-28 pb-16 lg:py-32">
        <!-- Background Decor -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-white opacity-40 mix-blend-overlay z-0 pointer-events-none"></div>
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-zipzap-red/10 rounded-full blur-3xl z-0"></div>

        <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14 z-10 mt-10 lg:mt-0">
            <!-- The Floating Hero Card -->
            <div class="relative w-full rounded-[2rem] lg:rounded-[3.5rem] overflow-hidden bg-gradient-to-br from-zipzap-red via-[#CC0000] to-[#800000] shadow-[0_20px_60px_-15px_rgba(220,38,38,0.5)]">
                
                <!-- Abstract glowing background shapes -->
                <div class="absolute top-0 right-0 w-[400px] lg:w-[800px] h-[400px] lg:h-[800px] bg-white opacity-[0.04] rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-[300px] lg:w-[600px] h-[300px] lg:h-[600px] bg-white opacity-[0.03] rounded-full blur-2xl transform -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>
                
                <div class="relative z-10 grid lg:grid-cols-2 gap-8 items-center p-6 sm:p-10 lg:p-14">
                    
                    <!-- Left Content -->
                    <div class="text-white order-2 lg:order-1 relative z-20">
                        <!-- Small badge -->
                        <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-black/15 backdrop-blur-md mb-8 border border-white/20 shadow-lg">
                            <span class="relative flex h-3 w-3">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                            <span class="text-xs sm:text-sm font-bold tracking-widest uppercase text-white/90">Peluang Karir Terbuka</span>
                        </div>

                        <!-- Main Heading -->
                        <h1 class="text-4xl sm:text-5xl lg:text-[3.5rem] font-black leading-[1.1] tracking-tight mb-6 text-white">
                            Temukan Jalanmu <br class="hidden sm:block">
                            untuk <span class="relative inline-block mt-2">
                                <span class="relative z-10">Berinovasi</span>
                                <!-- Underline decoration -->
                                <span class="absolute bottom-2 left-0 w-full h-4 lg:h-5 bg-[#00AEEF] -z-10 transform -rotate-2 origin-left"></span>
                            </span> <br>
                            & Wujudkan Mimpi
                        </h1>

                        <!-- Description -->
                        <p class="text-base sm:text-lg text-white/90 font-medium mb-10 max-w-lg leading-relaxed">
                            Jelajahi dan temukan arah kariermu bersama Zipzap.
Jadilah bagian dari tim yang saling menginspirasi dan terus berkembang.
                        </p>

                        <!-- Actions -->
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <a href="#openings" class="group relative px-6 py-3.5 bg-white text-zipzap-red font-black uppercase tracking-wider rounded-xl hover:bg-slate-50 transition-all shadow-xl hover:-translate-y-1 flex items-center justify-center gap-3 w-full sm:w-auto overflow-hidden">
                                <span class="relative z-10 flex items-center gap-2">
                                    Cari Karir
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </span>
                                <!-- Shine effect -->
                                <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-black/5 to-transparent group-hover:animate-[shine_1.5s_ease-in-out_infinite]"></div>
                            </a>
                            
                            
                        </div>
                    </div>

                    <!-- Right Visuals / Composition -->
                    <div class="relative h-[300px] sm:h-[400px] lg:h-[480px] w-full lg:-mr-16 order-1 lg:order-2">
                        <!-- Huge pill-shaped main image -->
                        <div class="absolute top-1/2 lg:top-0 -translate-y-1/2 lg:translate-y-0 right-0 w-[95%] lg:w-full h-full lg:h-[110%] rounded-l-[3rem] lg:rounded-l-[4rem] rounded-r-[2rem] lg:rounded-r-none overflow-hidden border-[6px] lg:border-8 border-white/10 shadow-2xl z-10">
                            <!-- Zoom effect image -->
                            <img src="{{ asset('storage/site-assets/hero-karir2.jpeg') }}" class="w-full h-full object-cover transform scale-105 hover:scale-100 transition-transform duration-1000 ease-out" alt="Kerja di Zipzap">
                            <!-- Gradient overlay for text legibility if needed -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-black/40 via-transparent to-transparent lg:hidden pointer-events-none"></div>
                        </div>

                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>


    <!-- Culture Section (Astra Style - White Theme) -->
    <section class="py-20 sm:py-32 bg-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
            style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l30 15v30L30 60 0 45V15z' fill='none' stroke='black' stroke-width='1'/%3E%3C/svg%3E'); background-size: 120px 120px;">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 lg:gap-20 items-center">
                <!-- Left Content (Dynamic Text) -->
                <div class="lg:col-span-5 min-w-0">
                    <p class="text-zipzap-red font-bold uppercase tracking-widest mb-4">Mengapa Zipzap?</p>
                    <div id="dynamicContent">
                        <h2 class="text-3xl sm:text-5xl font-extrabold mb-6 sm:mb-8 leading-tight text-slate-900 transition-all duration-500 opacity-100 transform translate-x-0"
                            id="slideTitle">
                            Grow <span class="bg-gradient-to-r from-zipzap-red to-red-400 bg-clip-text text-transparent">Yourself</span> <br> Everyday
                        </h2>
                        <p class="text-base sm:text-lg text-slate-600 leading-relaxed mb-10 sm:mb-16 max-w-md transition-all duration-500 opacity-100 transform translate-x-0"
                            id="slideDesc">
                            Kembangkan potensi diri melalui pembelajaran berkelanjutan, tantangan baru, dan lingkungan yang mendukung eksplorasi kemampuan terbaikmu.
                        </p>
                    </div>

                    <div class="flex items-center gap-10">
                        <div class="flex items-center gap-4">
                            <button
                                class="swiper-prev-custom w-14 h-14 flex items-center justify-center border border-slate-200 rounded-full text-slate-400 hover:bg-zipzap-red hover:text-white hover:border-zipzap-red transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button
                                class="swiper-next-custom w-14 h-14 flex items-center justify-center border border-slate-200 rounded-full text-slate-400 hover:bg-zipzap-red hover:text-white hover:border-zipzap-red transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                        <div class="swiper-progress-container !bg-slate-100">
                            <div class="swiper-progress-bar-el !bg-zipzap-red" id="cultureProgressBar"></div>
                        </div>
                    </div>
                </div>

                <!-- Right Slider -->
                <div class="lg:col-span-7 mt-8 lg:mt-0 min-w-0">
                    <div class="swiper cultureSwiper overflow-hidden rounded-3xl sm:rounded-[4rem] shadow-2xl">
                        <div class="swiper-wrapper">
                            @foreach (['growth-self.jpeg', 'growth-career.jpeg', 'growth-family.jpeg', 'growth-impact.jpeg'] as $img)
                                <div class="swiper-slide">
                                    <div class="bg-slate-50 p-2 h-full">
                                        <div class="rounded-[3.5rem] overflow-hidden aspect-[4/3]">
                                            <img src="{{ asset('storage/site-assets/' . $img) }}" class="w-full h-full object-cover"
                                                alt="Culture">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Section -->
    <section id="openings" class="py-24 sm:py-32 bg-slate-50/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Peluang Karir</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Lowongan Pekerjaan
                </p>
                <div class="mt-4 max-w-2xl mx-auto">
                    <div class="h-1 w-20 bg-zipzap-red mx-auto rounded-full"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @forelse ($careers as $career)
                    <div class="bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:border-slate-200 transition-all duration-500 group flex flex-col h-full">
                        <!-- Top Image -->
                        <div class="relative aspect-square overflow-hidden bg-slate-100">
                            <img src="{{ $career->image ? asset('storage/' . $career->image) : asset('storage/site-assets/career_culture.png') }}" 
                                alt="{{ $career->title }}" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <!-- Overlay Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>

                        <!-- Content Area -->
                        <div class="p-5 flex flex-col flex-1 text-center">
                            <h3 class="text-lg font-black text-slate-900 leading-tight mb-2 group-hover:text-zipzap-red transition-colors min-h-[3rem] flex items-center justify-center">
                                {{ $career->title }}
                            </h3>
                            
                            <!-- Location -->
                            <div class="flex items-center justify-center gap-1.5 text-xs font-bold text-slate-400 mb-6">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $career->location }}
                            </div>

                            <!-- Action Button -->
                            <div class="mt-auto pt-4 border-t border-slate-50">
                                <a href="{{ route('career.show', $career->slug) }}"
                                    class="inline-flex items-center justify-center w-full py-3 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-zipzap-red transition-all shadow-lg hover:shadow-red-200 transform hover:-translate-y-0.5">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <div class="bg-white rounded-[3rem] p-16 shadow-xl border border-slate-100 max-w-2xl mx-auto">
                            <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-8 text-zipzap-red animate-pulse">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <h3 class="text-3xl font-black text-slate-900 mb-4 tracking-tight">Belum Ada Lowongan</h3>
                            <p class="text-slate-500 font-medium leading-relaxed">Saat ini belum ada posisi yang dibuka. Silakan cek kembali nanti atau hubungi kami untuk informasi lebih lanjut.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @push('js')
        <!-- Swiper.js -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const titleEl = document.getElementById('slideTitle');
                const descEl = document.getElementById('slideDesc');

                const slideData = [{
                        title: 'Grow <span class="bg-gradient-to-r from-zipzap-red to-red-400 bg-clip-text text-transparent">Yourself</span> <br> Everyday',
                        desc: 'Kembangkan potensi diri melalui pembelajaran berkelanjutan, tantangan baru, dan lingkungan yang mendukung eksplorasi kemampuan terbaikmu.'
                    },
                    {
                        title: 'Grow <span class="bg-gradient-to-r from-zipzap-red to-red-400 bg-clip-text text-transparent">Career</span> <br> Forward',
                        desc: 'Bangun karier yang jelas dan berkelanjutan dengan kesempatan berkembang, peningkatan skill, dan jalur karier yang terbuka.'
                    },
                    {
                        title: 'Grow <span class="bg-gradient-to-r from-zipzap-red to-red-400 bg-clip-text text-transparent">Family</span> <br> Stronger',
                        desc: 'Kami percaya keseimbangan antara pekerjaan dan keluarga adalah kunci untuk hidup yang lebih sehat, lebih bahagia, dan lebih bermakna.'
                    },
                    {
                        title: 'Grow <span class="bg-gradient-to-r from-zipzap-red to-red-400 bg-clip-text text-transparent">Impact</span> <br> Meaningful',
                        desc: 'Jadilah bagian dari sesuatu yang lebih besar. Setiap kontribusi yang kamu berikan membawa dampak nyata bagi tim, perusahaan, dan masyarakat.'
                    }
                ];

                const cultureSwiper = new Swiper('.cultureSwiper', {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    loop: true,
                    speed: 800,
                    grabCursor: true,
                    navigation: {
                        nextEl: '.swiper-next-custom',
                        prevEl: '.swiper-prev-custom',
                    },
                });

                // Update function
                function syncContent() {
                    const data = slideData[cultureSwiper.realIndex];
                    if (!data) return;

                    // Fade Out
                    titleEl.classList.remove('opacity-100', 'translate-x-0');
                    titleEl.classList.add('opacity-0', '-translate-x-8');
                    descEl.classList.remove('opacity-100', 'translate-x-0');
                    descEl.classList.add('opacity-0', '-translate-x-8');

                    setTimeout(() => {
                        titleEl.innerHTML = data.title;
                        descEl.innerText = data.desc;

                        // Fade In
                        titleEl.classList.remove('opacity-0', '-translate-x-8');
                        titleEl.classList.add('opacity-100', 'translate-x-0');
                        descEl.classList.remove('opacity-0', '-translate-x-8');
                        descEl.classList.add('opacity-100', 'translate-x-0');
                    }, 400);

                    updateProgressBar();
                }

                function updateProgressBar() {
                    const bar = document.getElementById('cultureProgressBar');
                    if (bar) {
                        const progress = ((cultureSwiper.realIndex + 1) / slideData.length) * 100;
                        bar.style.width = progress + '%';
                    }
                }

                // Bind events
                cultureSwiper.on('slideChange', syncContent);

                // Initial call
                updateProgressBar();
                // syncContent() no need as HTML already has first slide content, 
                // but we call it anyway to ensure everything is in state
            });
        </script>
    @endpush
@endsection
