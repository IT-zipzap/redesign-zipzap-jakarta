@extends('layout.marketing')

@section('title',
    $settings['seo_landing_kaos_custom_jakarta_title'] ??
    'Kaos Custom Jakarta | Produksi Cepat untuk
    Event Besar')
@section('meta_description',
    $settings['seo_landing_kaos_custom_jakarta_description'] ??
    'Produsen pembuatan kaos custom
    untuk event perusahaan di Jakarta. Order mulai 150 pcs, kapasitas produksi hingga 1000 pcs/hari. Konsultasi gratis,
    mulai order sekarang.')


    @push('meta')
        <!-- Google Tag Manager -->
        <script>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-MCRMKCKN');
        </script>
        <!-- End Google Tag Manager -->
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18170723094"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'AW-18170723094');
        </script>
    @endpush

    @push('preloads')
        <link rel="preload" as="image" href="{{ asset('storage/site-assets/produksi-kaos.webp') }}" fetchpriority="high">
    @endpush

    @push('css')
        <!-- Swiper.js CSS (Required for product sliders if any) -->
        {{-- Swiper.js CSS (Handled globally in marketing.blade.php) --}}

        <style>
            /* Custom Styles from Kaos Product Page */
            .bg-dots-pattern {
                background-image: radial-gradient(rgba(0, 0, 0, 0.05) 1.5px, transparent 1.5px);
                background-size: 24px 24px;
            }

            h2 {
                font-size: clamp(24px, 3.2vw, 40px) !important;
            }

            @media (min-width: 1024px) {
                .hero-title {
                    font-size: 55px !important;
                }
            }

            .hexagon-shape {
                clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75 100%, 25% 100%, 0% 50%);
            }

            .pricing-card:hover {
                transform: translateY(-10px);
            }

            /* Hero Collage Styles (Used in extracted Gallery/Hero if needed) */
            .collage-container {
                position: relative;
                height: 420px;
                width: 100%;
            }

            .collage-img {
                position: absolute;
                border-radius: 2rem;
                overflow: hidden;
                border: 4px solid white;
                box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .animate-bounce-slow {
                animation: bounce-slow 4s ease-in-out infinite;
            }

            @keyframes bounce-slow {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-10px);
                }
            }

            /* Marquee Animation */
            @keyframes scroll-left {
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
                filter: grayscale(80%);
                opacity: 0.8;
                transition: all 0.3s ease;
                cursor: pointer;
            }

            .marquee-track-logos img:hover {
                filter: grayscale(0%);
                opacity: 1;
                transform: scale(1.1);
            }

            /* Float Animation */
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-20px);
                }
            }

            /* Glint/Shimmer Animation */
            @keyframes glint {
                0% {
                    transform: translateX(-100%) skewX(-15deg);
                }

                100% {
                    transform: translateX(250%) skewX(-15deg);
                }
            }
        </style>
    @endpush

@section('content')
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MCRMKCKN" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- 1. Navbar -->
    <div class="fixed top-4 inset-x-0 z-50 flex justify-center pointer-events-none transition-all duration-300"
        x-data="{ open: false }" @click.away="open = false">
        <div class="w-full max-w-7xl px-4 sm:px-6 lg:px-8 mx-auto pointer-events-auto">
            <nav
                class="bg-white/50 backdrop-blur-md border border-slate-200/60 rounded-2xl sm:rounded-full shadow-lg relative">
                <div class="px-4 sm:px-8">
                    <div class="flex justify-between h-14 sm:h-16 items-center">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 flex items-center gap-2">
                                <a href="#beranda" class="flex items-center">
                                    <img src="{{ asset('storage/logos/logo_dinavbar.webp') }}" class="h-10 w-auto"
                                        width="150" height="50" alt="Zipzap" decoding="async">
                                </a>
                            </div>
                        </div>
                        <!-- Center Menu -->
                        <div class="hidden lg:flex flex-1 justify-center items-center space-x-8" x-data="{ productDropdown: false }">
                            <a href="#about"
                                class="text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red transition-colors duration-200 font-medium pb-1 border-b-2">Tentang
                                Kami</a>
                            <a href="#features"
                                class="text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red transition-colors duration-200 font-medium pb-1 border-b-2">Keunggulan</a>
                            <a href="#product"
                                class="text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red transition-colors duration-200 font-medium pb-1 border-b-2">Portofolio</a>
                            <a href="#testimoni"
                                class="text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red transition-colors duration-200 font-medium pb-1 border-b-2">Testimoni</a>
                            <a href="#faq"
                                class="text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red transition-colors duration-200 font-medium pb-1 border-b-2">FAQ</a>
                        </div>
                        <!-- Right CTA -->
                        <div class="hidden lg:flex items-center">
                            <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                                class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent text-sm font-semibold rounded-full text-white bg-zipzap-green hover:bg-green-600 shadow-md transition-all">
                                Konsultasi Sekarang
                            </a>
                        </div>
                        <div class="flex items-center gap-2 lg:hidden">
                            <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                                class="inline-flex items-center justify-center px-4 py-1.5 border border-transparent text-xs font-semibold rounded-full text-white bg-zipzap-green hover:bg-green-600 shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                Konsultasi
                            </a>
                            <div class="-mr-2 flex items-center">
                                <button @click="open = ! open"
                                    class="inline-flex items-center justify-center p-2 text-slate-900 focus:outline-none"
                                    aria-label="Toggle Menu">
                                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Mobile Menu -->
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="lg:hidden fixed top-24 inset-x-4 z-40 bg-white/95 backdrop-blur-md shadow-xl border border-slate-200/60 rounded-2xl overflow-hidden pointer-events-auto"
            style="display: none;">
            <div class="pt-2 pb-3 space-y-1">
                <a href="#beranda" @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-slate-900 font-medium">Beranda</a>
                <a href="#about" @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-slate-900 font-medium">Tentang Kami</a>
                <a href="#features" @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-slate-900 font-medium">Keunggulan</a>
                <a href="#product" @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-slate-900 font-medium">Produk</a>
                <a href="#testimoni" @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-slate-900 font-medium">Testimoni</a>
                <a href="#faq" @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-slate-900 font-medium">FAQ</a>
                <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                    @click="open = false"
                    class="block pl-3 pr-4 py-3 border-l-4 border-zipzap-red text-zipzap-red bg-red-50 font-medium">Konsultasi</a>
            </div>
        </div>
    </div>

    <!-- 2. Hero Section  -->
    <section id="beranda" class="relative bg-white pt-24 lg:pt-28 pb-4 lg:pb-6 overflow-hidden" x-data="{
        showModal: false,
        activeSource: '',
        leadName: '',
        leadInstitution: '',
        leadWhatsapp: '',
        leadEmail: '',
        isSubmitting: false,
        submitted: false,
        downloadLink: '',
        openModal(source) {
            this.activeSource = source;
            this.showModal = true;
            this.submitted = false;
            this.downloadLink = '';
        },
        async submitLead() {
            if (!this.leadName || !this.leadWhatsapp) return;
            this.isSubmitting = true;
            try {
                const res = await fetch('/leads', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        name: this.leadName,
                        institution: this.leadInstitution,
                        whatsapp: this.leadWhatsapp,
                        email: this.leadEmail,
                        source: this.activeSource
                    })
                });
                const data = await res.json();
                if (data.success && data.link) {
                    this.downloadLink = data.link;
                    this.submitted = true;
                    window.open(data.link, '_blank');
                }
            } catch (e) { console.error(e); } finally { this.isSubmitting = false; }
        },
        resetModal() {
            this.showModal = false;
            this.leadName = '';
            this.leadInstitution = '';
            this.leadWhatsapp = '';
            this.leadEmail = '';
            this.submitted = false;
            this.downloadLink = '';
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pb-16 lg:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 lg:gap-0 items-center">

                <!-- Left Content (Text) -->
                <div class="text-center lg:text-left lg:col-span-6 order-2 lg:order-1 mt-0">
                    <!-- Badge -->
                    <div
                        class="hidden md:inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="w-5 h-5 mr-2">
                            <path fill-rule="evenodd"
                                d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.498 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.307 4.491 4.491 0 0 1-1.307-3.497A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.498 4.49 4.49 0 0 1 3.498-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z"
                                clip-rule="evenodd" />
                        </svg>
                        Produksi Kaos Custom
                    </div>

                    <!-- Mobile Hero Image (Hidden on Desktop) -->
                    <div class="lg:hidden mb-6 relative">
                        <!-- Background Geometric Shapes (Mobile) -->
                        <div class="absolute -top-10 -right-10 w-48 h-48 bg-red-50/50 rounded-full blur-3xl -z-10"></div>
                        <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-blue-50/50 rounded-full blur-3xl -z-10">
                        </div>

                        <div class="relative mx-auto w-full flex items-center justify-center">
                            @if (isset($contentData['hero']['image']) && $contentData['hero']['image'])
                                <img src="{{ asset('storage/' . $contentData['hero']['image']) }}" alt="Zipzap Production"
                                    class="w-[85%] h-auto object-contain drop-shadow-[0_20px_35px_rgba(0,0,0,0.15)]"
                                    width="560" height="560" fetchpriority="high" decoding="async">
                            @else
                                <img src="{{ asset('storage/site-assets/produksi-kaos.webp') }}" alt="Zipzap Production"
                                    class="w-[85%] h-auto object-contain drop-shadow-[0_20px_35px_rgba(0,0,0,0.15)]"
                                    width="560" height="560" fetchpriority="high" decoding="async">
                            @endif

                            <!-- Floating Card (Mobile) -->
                            <div
                                class="absolute bottom-10 -left-4 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-3 flex items-center gap-3 border border-white/50 animate-float scale-90">
                                <div class="bg-green-100/80 p-2 rounded-xl text-zipzap-green">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="text-left pr-4">
                                    <p class="text-[10px] font-bold text-slate-900 leading-tight">Jaminan 100%</p>
                                    <p class="text-[8px] uppercase tracking-wider font-bold text-slate-400 leading-tight">
                                        Tepat Waktu</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <h1
                        class="hero-title text-3xl tracking-tight font-black text-slate-900 sm:text-4xl md:text-5xl lg:leading-[1.1]">
                        Produksi Kaos Custom<br>
                        Skala Besar untuk <span class="text-zipzap-red italic">Event, Gathering & Merchandise</span>
                    </h1>

                    <p
                        class="mt-4 lg:mt-8 text-base text-slate-600 sm:text-lg max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        Kami melayani produksi kaos custom untuk event perusahaan, instansi, organisasi, dan vendor.
                        Pemesanan mulai 150 pcs hingga puluhan ribu pcs dengan pilihan bahan lengkap dan proses produksi
                        yang terukur. Mulai dari jahit, sablon, hingga finishing, setiap proses dirancang untuk menghasilkan
                        kualitas yang konsisten.
                    </p>



                    <div
                        class="mt-6 lg:mt-8 flex flex-row items-center gap-2 lg:gap-4 relative z-20 justify-center lg:justify-start lg:max-w-md w-full">
                        <div class="flex-1">
                            <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                                target="_blank"
                                class="w-full flex items-center justify-center px-3 py-2.5 sm:px-6 sm:py-3 border border-transparent text-[11px] sm:text-sm font-bold rounded-full text-white bg-zipzap-red hover:bg-red-700 transition-all shadow-lg shadow-red-500/20 hover:shadow-red-500/40 transform hover:-translate-y-0.5">
                                <span class="truncate">Konsultasi via Whatsapp</span>
                            </a>
                        </div>
                        <div class="flex-1">
                            <a href="#product"
                                class="w-full flex items-center justify-center px-3 py-2.5 sm:px-6 sm:py-3 border-2 border-slate-200 text-[11px] sm:text-sm font-bold rounded-full text-slate-700 bg-white hover:bg-slate-50 transition-all hover:border-slate-300 transform hover:-translate-y-0.5">
                                <span class="truncate">Lihat Hasil Produksi</span>
                            </a>
                        </div>
                    </div>

                    <!-- Lead Capture Modal -->
                    <template x-teleport="body">
                        <div x-show="showModal" x-cloak
                            class="fixed inset-0 z-[999] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
                            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                            <div @click.away="resetModal()"
                                class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 relative"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100">

                                <button @click="resetModal()"
                                    class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                <!-- Before Submit -->
                                <div x-show="!submitted">
                                    <div class="text-center mb-6">
                                        <div
                                            class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-7 h-7 text-zipzap-red" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-extrabold text-slate-900"
                                            x-text="activeSource.includes('warna') ? 'Download Pilihan Warna' : 'Download Size Chart'">
                                        </h3>
                                        <p class="text-sm text-slate-500 mt-1">Isi data singkat untuk melanjutkan download
                                        </p>
                                    </div>
                                    <form @submit.prevent="submitLead()" class="space-y-3">
                                        <div>
                                            <label for="lead_name"
                                                class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">Nama
                                                Lengkap <span class="text-red-500">*</span></label>
                                            <input id="lead_name" type="text" x-model="leadName" required
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                        </div>
                                        <div>
                                            <label for="lead_institution"
                                                class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">Instansi
                                                / Perusahaan</label>
                                            <input id="lead_institution" type="text" x-model="leadInstitution"
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                        </div>
                                        <div>
                                            <label for="lead_whatsapp"
                                                class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">No.
                                                WhatsApp <span class="text-red-500">*</span></label>
                                            <input id="lead_whatsapp" type="text" x-model="leadWhatsapp" required
                                                placeholder="08xxxxxxxxxx"
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                        </div>
                                        <div>
                                            <label for="lead_email"
                                                class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">Email</label>
                                            <input id="lead_email" type="email" x-model="leadEmail"
                                                placeholder="email@contoh.com"
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                        </div>
                                        <button type="submit" :disabled="isSubmitting"
                                            class="w-full bg-zipzap-red text-white font-extrabold rounded-xl py-3 hover:bg-red-700 shadow-lg shadow-red-200 transition-all flex justify-center items-center gap-2 mt-2">
                                            <span x-show="!isSubmitting">Download Sekarang</span>
                                            <span x-show="isSubmitting" class="flex items-center">
                                                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none"
                                                    viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                    </path>
                                                </svg>
                                                Memproses...
                                            </span>
                                        </button>
                                    </form>
                                </div>

                                <!-- After Submit - Success -->
                                <div x-show="submitted" class="text-center py-4">
                                    <div
                                        class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-extrabold text-slate-900 mb-2">Terima Kasih!</h3>
                                    <p class="text-sm text-slate-500 mb-6">File sedang didownload. Jika tidak terdownload
                                        otomatis, klik tombol di bawah.</p>
                                    <a :href="downloadLink" target="_blank"
                                        class="inline-flex items-center px-6 py-3 bg-zipzap-red text-white font-bold rounded-xl hover:bg-red-700 transition-all shadow-lg shadow-red-200 gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        Download Manual
                                    </a>
                                    <button @click="resetModal()"
                                        class="block w-full mt-3 text-sm text-slate-400 hover:text-slate-600 font-bold">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </template>

                </div>

                <!-- Right Content (Image) - Hidden on Mobile, Visible on Desktop -->
                <div class="hidden lg:block relative lg:col-span-6 order-1 lg:order-2 -ml-4 lg:-ml-6">

                    <!-- Background Geometric Shapes -->
                    <div class="absolute -top-10 -right-10 w-64 h-64 bg-red-50/50 rounded-full blur-3xl -z-10">
                    </div>
                    <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -z-10">
                    </div>

                    <!-- Main Hero Image Area -->
                    <div
                        class="relative mx-auto w-full flex items-center justify-center transform hover:scale-[1.02] lg:translate-y-8 transition-transform duration-500">
                        <img src="{{ asset('storage/site-assets/produksi-kaos.webp') }}" alt="Zipzap Production"
                            class="w-full h-auto object-contain drop-shadow-[0_25px_40px_rgba(0,0,0,0.15)]" width="800"
                            height="800" fetchpriority="high" decoding="async">

                        <!-- Floating Card 1 -->
                        <div
                            class="absolute bottom-16 -left-8 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-3.5 flex items-center gap-3 border border-white/50 animate-float">
                            <div class="bg-green-100/80 p-2 rounded-xl text-zipzap-green">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7">
                                    </path>
                                </svg>
                            </div>
                            <div class="text-left pr-4">
                                <p class="text-xs font-bold text-slate-900 leading-tight">Jaminan 100%</p>
                                <p class="text-[9px] uppercase tracking-wider font-bold text-slate-400 leading-tight">Tepat
                                    Waktu & Berkualitas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 lg:-mt-12 mb-10 lg:mb-14">
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-50 p-6 sm:p-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-2 gap-y-8 items-center">

                    <!-- Item 1: Tahun Pengalaman -->
                    <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-red-50 rounded-full flex-shrink-0 flex items-center justify-center text-zipzap-red">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                                x-data="{ count: 0, target: 10 }" x-init="let observer = new IntersectionObserver((entries) => {
                                    if (entries[0].isIntersecting) {
                                        let startTime = null;
                                        const animate = (timestamp) => {
                                            if (!startTime) startTime = timestamp;
                                            let progress = Math.min((timestamp - startTime) / 2000, 1);
                                            count = Math.floor(progress * target);
                                            if (progress < 1) requestAnimationFrame(animate);
                                        };
                                        requestAnimationFrame(animate);
                                        observer.disconnect();
                                    }
                                });
                                observer.observe($el);">
                                <span class="text-base sm:text-lg font-black">›</span>
                                <span x-text="count">0</span> +
                            </p>
                            <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Tahun Pengalaman
                            </p>
                        </div>
                    </div>

                    <!-- Item 2: Perusahaan & Instansi -->
                    <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-red-50 rounded-full flex-shrink-0 flex items-center justify-center text-zipzap-red">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                                x-data="{ count: 0, target: 3000 }" x-init="let observer = new IntersectionObserver((entries) => {
                                    if (entries[0].isIntersecting) {
                                        let startTime = null;
                                        const animate = (timestamp) => {
                                            if (!startTime) startTime = timestamp;
                                            let progress = Math.min((timestamp - startTime) / 2000, 1);
                                            count = Math.floor(progress * target);
                                            if (progress < 1) requestAnimationFrame(animate);
                                        };
                                        requestAnimationFrame(animate);
                                        observer.disconnect();
                                    }
                                });
                                observer.observe($el);">
                                <span class="text-base sm:text-lg font-black">›</span>
                                <span x-text="count.toLocaleString('id-ID')">0</span> +
                            </p>
                            <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Perusahaan &
                                Instansi</p>
                        </div>
                    </div>

                    <!-- Item 3: Orderan Diselesaikan -->
                    <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-red-50 rounded-full flex-shrink-0 flex items-center justify-center text-zipzap-red">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                                x-data="{ count: 0, target: 4000 }" x-init="let observer = new IntersectionObserver((entries) => {
                                    if (entries[0].isIntersecting) {
                                        let startTime = null;
                                        const animate = (timestamp) => {
                                            if (!startTime) startTime = timestamp;
                                            let progress = Math.min((timestamp - startTime) / 2000, 1);
                                            count = Math.floor(progress * target);
                                            if (progress < 1) requestAnimationFrame(animate);
                                        };
                                        requestAnimationFrame(animate);
                                        observer.disconnect();
                                    }
                                });
                                observer.observe($el);">
                                <span class="text-base sm:text-lg font-black">›</span>
                                <span x-text="count.toLocaleString('id-ID')">0</span> +
                            </p>
                            <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Orderan Diselesaikan
                            </p>
                        </div>
                    </div>

                    <!-- Item 4: Kapasitas Produksi -->
                    <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-red-50 rounded-full flex-shrink-0 flex items-center justify-center text-zipzap-red">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                                x-data="{ count: 0, target: 1000 }" x-init="let observer = new IntersectionObserver((entries) => {
                                    if (entries[0].isIntersecting) {
                                        let startTime = null;
                                        const animate = (timestamp) => {
                                            if (!startTime) startTime = timestamp;
                                            let progress = Math.min((timestamp - startTime) / 2000, 1);
                                            count = Math.floor(progress * target);
                                            if (progress < 1) requestAnimationFrame(animate);
                                        };
                                        requestAnimationFrame(animate);
                                        observer.disconnect();
                                    }
                                });
                                observer.observe($el);">
                                <span class="text-base sm:text-lg font-black">›</span>
                                <span x-text="count.toLocaleString('id-ID')">0</span> +
                            </p>
                            <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Kapasitas
                                Produksi/Hari</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- 4.5 Problem & Solution Comparison -->
    <section class="py-24 bg-white overflow-hidden border-t border-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span
                    class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                    Tantangan Produksi Kaos Untuk Event
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                    style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                    Hasilkan Kaos Event Skala Besar <span class="text-zipzap-red italic">Tanpa Drama</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
                <!-- Left: The Problems -->
                <div class="space-y-8 order-2 lg:order-1 text-right">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-6">
                        Pernah Ngalamin Bikin Kaos Tapi Hasilnya...
                    </h3>

                    <div class="space-y-6">
                        <div class="flex items-center justify-end gap-4 group">
                            <div class="text-right">
                                <h3 class="font-bold text-slate-950 group-hover:text-zipzap-red transition-colors">Bahan
                                    Panas & Luntur</h3>
                                <p class="text-xs text-slate-600 font-medium text-wrap">Kualitas kain rendah yang tidak
                                    nyaman dipakai seharian.</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center shrink-0 group-hover:bg-red-50 transition-colors">
                                <svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 group">
                            <div class="text-right">
                                <h3 class="font-bold text-slate-950 group-hover:text-zipzap-red transition-colors">Admin
                                    Slow Respon</h3>
                                <p class="text-xs text-slate-600 font-medium">Bikin emosi karena tanya status pesanan
                                    sangat lambat.</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center shrink-0 group-hover:bg-red-50 transition-colors">
                                <svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 group">
                            <div class="text-right">
                                <h3 class="font-bold text-slate-950 group-hover:text-zipzap-red transition-colors">Jahitan
                                    Tidak Rapi</h3>
                                <p class="text-xs text-slate-600 font-medium">Hasil akhir berantakan dan tidak layak untuk
                                    profesional.</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center shrink-0 group-hover:bg-red-50 transition-colors">
                                <svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 group">
                            <div class="text-right">
                                <h3 class="font-bold text-slate-950 group-hover:text-zipzap-red transition-colors">Produksi
                                    Molor</h3>
                                <p class="text-xs text-slate-600 font-medium">Event sudah dekat tapi baju belum juga
                                    dikirim.</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center shrink-0 group-hover:bg-red-50 transition-colors">
                                <svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Center: The Visual -->
                <div class="order-1 lg:order-2">
                    <div class="relative group">
                        <!-- Decorative glow -->
                        <div
                            class="absolute -inset-4 bg-gradient-to-r from-red-500/20 to-slate-200/20 rounded-[3rem] blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                        </div>

                        <div
                            class="relative rounded-[3rem] overflow-hidden border-4 border-white shadow-2xl transition-transform duration-700 hover:scale-[1.02]">
                            <img src="{{ asset('storage/site-assets/masalah produksi kaos.webp') }}"
                                alt="Masalah Produksi Kaos" class="w-full h-auto object-cover aspect-[4/5]"
                                width="600" height="750" loading="lazy" decoding="async">

                            <!-- Floating Badge -->
                            <div
                                class="absolute bottom-10 left-10 right-10 bg-white/90 backdrop-blur-md p-6 rounded-2xl border border-white shadow-xl">
                                <p class="text-slate-900 font-bold text-sm leading-relaxed">
                                    "Jangan ulang kesalahan yang sama. Kaos seragam adalah cerminan profesionalisme tim
                                    Anda."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: The Solution -->
                <div class="order-3 lg:order-3">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-6">
                        Di Zipzap, Semua Jadi <br> Lebih Mudah.
                    </h3>

                    <div class="relative space-y-2.5">
                        <!-- Vertical Success Line -->
                        <div
                            class="absolute left-5 top-8 bottom-20 w-px bg-gradient-to-b from-green-500/50 via-green-200 to-transparent hidden sm:block">
                        </div>

                        <!-- Solution Card 1 -->
                        <div
                            class="relative group bg-slate-50/50 backdrop-blur-sm p-3.5 rounded-2xl border border-transparent hover:border-green-100 hover:bg-white hover:shadow-xl hover:-translate-x-1.5 transition-all duration-500">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shrink-0 shadow-lg shadow-green-200 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-black text-slate-900 text-base uppercase leading-tight tracking-tight">
                                        Jahitan Rapi & <br> Sablon Presisi</h3>
                                    <p
                                        class="text-[10px] text-slate-600 font-bold mt-0.5 leading-relaxed italic opacity-80 group-hover:opacity-100 transition-opacity">
                                        Standar QC ketat untuk setiap helai kain.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Solution Card 2 -->
                        <div
                            class="relative group bg-slate-50/50 backdrop-blur-sm p-3.5 rounded-2xl border border-transparent hover:border-green-100 hover:bg-white hover:shadow-xl hover:-translate-x-1.5 transition-all duration-500">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shrink-0 shadow-lg shadow-green-200 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-black text-slate-900 text-base uppercase leading-tight tracking-tight">
                                        Desain 100% <br> Sesuai Orderan</h3>
                                    <p
                                        class="text-[10px] text-slate-600 font-bold mt-0.5 leading-relaxed italic opacity-80 group-hover:opacity-100 transition-opacity">
                                        Visualisasi mock-up sebelum naik produksi massal.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Solution Card 3 -->
                        <div
                            class="relative group bg-slate-50/50 backdrop-blur-sm p-3.5 rounded-2xl border border-transparent hover:border-green-100 hover:bg-white hover:shadow-xl hover:-translate-x-1.5 transition-all duration-500">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shrink-0 shadow-lg shadow-green-200 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-black text-slate-900 text-base uppercase leading-tight tracking-tight">
                                        Bahan Awet & <br> Kualitas Premium</h3>
                                    <p
                                        class="text-[10px] text-slate-600 font-bold mt-0.5 leading-relaxed italic opacity-80 group-hover:opacity-100 transition-opacity">
                                        Hanya menggunakan kain pilihan dari supplier terpercaya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. About Us -->
    <section id="about" class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <div>
                        <span
                            class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                            Tentang Kami
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                            style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                            Partner Produksi Kaos<br> yang Fokus pada<br> <span class="text-zipzap-red italic">Kualitas &
                                Kecepatan</span>
                        </h2>
                    </div>

                    <p class="text-base text-slate-600 leading-relaxed font-medium max-w-xl">
                        Zipzap Corporation berdiri sejak 2015 sebagai spesialis produksi kaos & poloshirt custom untuk event
                        skala besar. Kami hadir untuk membantu perusahaan dan instansi mendapatkan pakaian custom
                        berkualitas premium dengan kapasitas produksi hingga 1.000 pcs per hari dan minimal order mulai dari
                        150 pcs.
                    </p>

                    <!-- Process List -->
                    <div class="grid grid-cols-2 gap-y-4 gap-x-8">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-zipzap-red rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-slate-600 text-sm">Cutting (Potong)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-zipzap-red rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-slate-600 text-sm">Printing (Sablon/Bordir)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-zipzap-red rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-slate-600 text-sm">Sewing (Jahit)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-zipzap-red rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-slate-600 text-sm">Finishing (QC/Packing)</span>
                        </div>
                    </div>


                </div>

                <!-- Right Visuals (Single Elegant Image) -->
                <div class="relative">
                    <!-- Main Image -->
                    <div class="relative rounded-[3rem] overflow-hidden shadow-2xl border-4 border-white">
                        <img src="{{ asset('storage/site-assets/zipzap produksi kaos custom.webp') }}"
                            class="w-full h-[400px] object-cover" width="600" height="400"
                            alt="Produksi Kaos Custom Zipzap" loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-slate-900/5"></div>
                    </div>

                    <!-- Floating Badge (Hanging outside bottom right corner) -->
                    <div class="absolute bg-zipzap-red text-white flex flex-col justify-center shadow-lg"
                        style="width: 200px; height: 110px; border-radius: 1.25rem; border: 3px solid white; padding: 14px; bottom: -20px; right: -20px; z-index: 30;">
                        <div class="flex items-baseline gap-1" style="line-height: 1;">
                            <span class="font-black" style="font-size: 28px; line-height: 1;">10+</span>
                            <span class="font-black text-xs" style="line-height: 1;">Tahun</span>
                        </div>
                        <p class="font-bold text-white/95" style="font-size: 9px; line-height: 1.3; margin-top: 6px;">
                            Pengalaman di industri konveksi & garment.
                        </p>
                    </div>

                    <!-- Decorative Patterns -->
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-dots-pattern opacity-10 -z-10"></div>
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-dots-pattern opacity-10 -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Trusted By -->
    @include('components.section.trusted-by', ['hideFloatingCard' => true])


    <section id="features" class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="border border-slate-200/60 rounded-[2.5rem] p-8 md:p-16" style="background-color: #f8fafc;">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                    <!-- Left Column: Title & Intro -->
                    <div class="lg:col-span-5 space-y-6 text-left">
                        <div class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-black tracking-widest uppercase w-max"
                            style="background-color: #fef2f2; border-color: #fee2e2; color: #E01F26;">
                            <!-- Ribbon medal icon -->
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <circle cx="12" cy="10" r="4" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14c-4.418 0-8 3.582-8 8m16 0c0-4.418-3.582-8-8-8Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m8.5 17 1 4 2.5-3.5 2.5 3.5 1-4" />
                            </svg>
                            <span>Lebih Tenang Bersama Kami</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight leading-[1.1]"
                            style="font-size: clamp(24px, 3.2vw, 42px);">
                            Produksi Kaos Custom<br>
                            <span style="color: #E01F26;">Lebih Aman dengan<br>Garansi yang Jelas</span>
                        </h2>
                        <p class="text-slate-600 text-sm md:text-base leading-relaxed font-medium">
                            Ketepatan waktu dan kualitas produk adalah prioritas kami. Garansi ini kami berikan agar Anda
                            bisa memesan dengan tenang dan percaya diri.
                        </p>
                    </div>

                    <!-- Right Column: Guarantee Cards Stacked -->
                    <div class="lg:col-span-7 space-y-6">

                        <!-- Card 1: Garansi Pengiriman Tepat Waktu -->
                        <div
                            class="bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-[0_8px_30px_rgb(15,17,21,0.02)] flex gap-6 items-start">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0"
                                style="background-color: #fef2f2; color: #E01F26;">
                                <!-- Calendar icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base md:text-lg font-black text-slate-900 leading-tight">
                                    Garansi Pengiriman Tepat Waktu
                                </h3>
                                <p class="text-slate-500 font-medium text-xs md:text-sm leading-relaxed">
                                    Pesanan Anda akan dikirim sesuai <span class="font-bold text-slate-900">timeline yang
                                        sudah disepakati.</span> Kalau sampai telat karena kesalahan kami, Anda <span
                                        class="font-bold" style="color: #E01F26;">tidak perlu melunasi sisa
                                        pembayaran.</span>
                                </p>
                            </div>
                        </div>

                        <!-- Card 2: Garansi Hasil Produksi -->
                        <div
                            class="bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-[0_8px_30px_rgb(15,17,21,0.02)] flex gap-6 items-start">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0"
                                style="background-color: #fef2f2; color: #E01F26;">
                                <!-- Shield check icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base md:text-lg font-black text-slate-900 leading-tight">
                                    Garansi Hasil Produksi
                                </h3>
                                <p class="text-slate-500 font-medium text-xs md:text-sm leading-relaxed">
                                    Setiap kaos diproduksi sesuai <span class="font-bold text-slate-900">lembar
                                        approval</span> yang sudah Anda setujui. Kalau ada cacat di hasil jahit, ukuran,
                                    atau sablon, kami <span class="font-bold" style="color: #E01F26;">ganti baru 100%
                                        tanpa biaya tambahan.</span>
                                </p>
                            </div>
                        </div>

                        <!-- Card 3: Garansi Jahitan -->
                        <div
                            class="bg-white rounded-[2rem] p-6 md:p-8 border border-slate-100 shadow-[0_8px_30px_rgb(15,17,21,0.02)] flex gap-6 items-start">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0"
                                style="background-color: #fef2f2; color: #E01F26;">
                                <!-- Scissors icon -->
                                <svg class="w-6 h-6 transform -scale-x-100" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7.828 7.828a4 4 0 1 0-5.656-5.656 4 4 0 0 0 5.656 5.656Zm0 0L22 22M16.172 7.828a4 4 0 1 1 5.656-5.656 4 4 0 0 1-5.656 5.656Zm0 0L2 22" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base md:text-lg font-black text-slate-900 leading-tight">
                                    Garansi Jahitan
                                </h3>
                                <p class="text-slate-500 font-medium text-xs md:text-sm leading-relaxed">
                                    Kami memberikan <span class="font-bold text-slate-900">garansi jahitan selama 1
                                        tahun.</span> Jika terjadi kerusakan akibat kesalahan produksi, kami siap
                                    memperbaiki atau menggantinya <span class="font-bold" style="color: #E01F26;">tanpa
                                        biaya tambahan.</span>
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>




    <!-- 6. Galeri Produk (Manual) -->
    <section id="product" class="py-24 bg-slate-50/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span
                    class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                    Portofolio Pilihan
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                    style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                    Berbagai <span class="text-zipzap-red italic">Hasil Produksi</span> <br>Kaos Custom dari Kami
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1: Kaos Seragam PT Karya Logistic -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col">
                    <div>
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ asset('storage/site-assets/kaos acara matari.webp') }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="Kaos Seragam PT Karya Logistic" width="600" height="750" loading="lazy"
                                decoding="async">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter">Kaos Seragam
                                <br>PT Karya Logistik
                            </h3>
                            <div
                                class="space-y-2.5 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Jumlah -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Jumlah 2800 pcs</span>
                                </div>
                                <!-- Bahan -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Bahan Cotton Combed 30s</span>
                                </div>
                                <!-- Sablon -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Sablon Rubber</span>
                                </div>
                                <!-- Warna -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Warna Hitam</span>
                                </div>
                                <!-- Selesai -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Selesai dalam 20 hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Kaos Merchandise Rapid Tyres -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col">
                    <div>
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ asset('storage/site-assets/kaos merchandise rapid tyres.webp') }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="Kaos Merchandise Rapid Tyres" width="600" height="750" loading="lazy"
                                decoding="async">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter">Kaos Merchandise
                                <br>Rapid Tyres
                            </h3>
                            <div
                                class="space-y-2.5 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Jumlah -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Jumlah 550 pcs</span>
                                </div>
                                <!-- Bahan -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Bahan Cotton Combed 30s</span>
                                </div>
                                <!-- Sablon -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Sablon Rubber</span>
                                </div>
                                <!-- Warna -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Warna Hitam</span>
                                </div>
                                <!-- Selesai -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Selesai dalam 5 hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Kaos Event Kemerdekaan Jakarta International Container Terminal -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col">
                    <div>
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ asset('storage/site-assets/kaos event jict.webp') }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="Kaos Event Kemerdekaan Jakarta International Container Terminal" width="600"
                                height="750" loading="lazy" decoding="async">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter"
                                style="font-size: 0.95rem; line-height: 1.25;">Kaos Event Kemerdekaan <br><span
                                    class="text-xs text-slate-500 font-bold block mt-1">Jakarta International Container
                                    Terminal</span></h3>
                            <div
                                class="space-y-2.5 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Jumlah -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Jumlah 850 pcs</span>
                                </div>
                                <!-- Bahan -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Bahan Cotton Combed 24s</span>
                                </div>
                                <!-- Sablon -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Sablon Rubber</span>
                                </div>
                                <!-- Warna -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Warna Merah</span>
                                </div>
                                <!-- Selesai -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Selesai dalam 6 hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Kaos Event Gathering Labiru Tour -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col">
                    <div>
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ asset('storage/site-assets/kaos gathering labiru tour.webp') }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="Kaos Event Gathering Labiru Tour" width="600" height="750" loading="lazy"
                                decoding="async">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter">Kaos Event
                                Gathering <br>Labiru Tour</h3>
                            <div
                                class="space-y-2.5 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Jumlah -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Jumlah 120 pcs</span>
                                </div>
                                <!-- Bahan -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Bahan Cotton Combed 30s</span>
                                </div>
                                <!-- Sablon -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Sablon DTF</span>
                                </div>
                                <!-- Warna -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Warna Biru Benhur</span>
                                </div>
                                <!-- Selesai -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="3">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="2" fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>Selesai dalam 2 hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Pricing -->
    <section id="pricing" class="py-24 bg-white relative overflow-hidden" x-data="{ activeTab: '{{ $category->slug ?? 'kaos' }}' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span
                    class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                    Pilihan Harga
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                    style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                    Price List {{ $category->name ?? 'Kaos' }} Custom <span class="text-zipzap-red italic">Terbaik</span>
                </h2>
            </div>
            <div x-show="activeTab === 'kaos'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl mx-auto items-stretch">
                <div
                    class="hidden lg:flex bg-gradient-to-br from-zipzap-red via-[#8A0A0F] to-[#3B0508] rounded-3xl p-8 text-white relative overflow-hidden flex-col justify-between group">
                    <!-- Decorative circles -->
                    <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full"></div>
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full"></div>

                    <div class="relative z-10 w-full">
                        <h3 class="text-3xl text-white font-black leading-tight mb-3">
                            Pesan Sekarang <br> Dapatkan <span class="text-white underline underline-offset-4">Diskon
                                !</span>
                        </h3>
                        <p class="text-red-100 text-sm hidden">Berlaku untuk pemesanan pertama kali dengan minimum order 72
                            pcs.</p>
                    </div>

                    <div
                        class="absolute bottom-0 -left-12 w-[130%] h-[75%] pointer-events-none group-hover:scale-105 transition-transform duration-700 ease-out">
                        <img src="{{ asset('storage/site-assets/hargakaos.webp') }}" alt="Promo Zipzap"
                            class="w-full h-full object-contain object-bottom drop-shadow-2xl" width="600"
                            height="400" loading="lazy" decoding="async">
                    </div>
                </div>

                <!-- Pricing Card 1 (Promotion Tees) -->
                <div
                    class="bg-white rounded-3xl p-8 shadow-xl text-slate-900 border border-slate-100 relative overflow-hidden flex flex-col justify-between">
                    <div class="">
                        <h3 class="text-3xl font-black text-slate-950 mb-1">Promotion Tees</h3>
                        <p class="text-slate-600 font-medium text-sm">Ideal untuk kebutuhan promosi.</p>

                        <hr class="border-red-500 border-t-2 w-full my-6 opacity-80">

                        <div class="mb-8 flex items-baseline gap-1">
                            <span class="text-5xl font-black text-red-600">Rp 59k</span>
                            <span class="text-slate-600 font-bold text-sm">/pcs</span>
                        </div>
                    </div>

                    <div class="relative z-10">
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Bahan PE Soft</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Bahan anti kusut</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Gratis packing</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Gratis sablon DTF 1 lokasi</span>
                            </li>
                        </ul>

                        <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                            class="block w-full text-center px-6 py-4 bg-red-50 text-red-600 font-black rounded-2xl hover:bg-zipzap-red hover:text-white transition-all transform hover:-translate-y-1 shadow-sm uppercase tracking-wider">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>

                <!-- Pricing Card 2 (Premium Tees) -->
                <div
                    class="bg-white rounded-3xl p-8 shadow-xl text-slate-900 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <h3 class="text-3xl font-black text-slate-950 mb-1">Popular Tees</h3>
                        <p class="text-slate-600 font-medium text-sm">Ideal untuk kaos kantor dan event.</p>

                        <hr class="border-red-500 border-t-2 w-full my-6 opacity-80">

                        <div class="mb-8 flex items-baseline gap-1">
                            <span class="text-5xl font-black text-red-600">Rp 79rb</span>
                            <span class="text-slate-600 font-bold text-sm">/pcs</span>
                        </div>
                    </div>

                    <div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Bahan Katun Combed</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Bahan adem dan nyaman dipakai</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Gratis packing</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-slate-700 font-semibold text-sm">Gratis sablon/DTF 2 lokasi</span>
                            </li>
                        </ul>

                        <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                            class="block w-full text-center px-6 py-4 bg-red-50 text-red-600 font-black rounded-2xl hover:bg-zipzap-red hover:text-white transition-all transform hover:-translate-y-1 shadow-sm uppercase tracking-wider">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7.5 Material Section -->
    <section id="material" class="py-24 relative overflow-hidden bg-slate-50 border-y border-slate-100">
        <!-- Glow accents -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-red-500/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-stretch">
                <!-- Column 1: Left Text -->
                <div class="flex flex-col justify-center text-center lg:text-left mb-8 lg:mb-0">
                    <div>
                        <span
                            class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-6">
                            Material
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight mb-6"
                            style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                            Material <br> <span class="text-zipzap-red italic">Bahan Kaos</span>
                        </h2>
                        <p class="text-slate-600 text-sm leading-relaxed font-medium">
                            Kami menyediakan berbagai pilihan bahan kaos sesuai kebutuhan dan budget Anda, tanpa
                            mengorbankan kenyamanan.
                        </p>
                    </div>
                </div>

                <!-- Column 2: PE Soft Card -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ asset('storage/site-assets/bahan pe soft.webp') }}" alt="Bahan PE Soft"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter">PE Soft</h3>
                            <div
                                class="space-y-3 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Poin 1 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Cepat kering</span>
                                </div>
                                <!-- Poin 2 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Tidak mudah kusut</span>
                                </div>
                                <!-- Poin 3 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Warna lebih awet</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Column 3: Cotton Combed Card -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ asset('storage/site-assets/bahan cotton combed.webp') }}"
                                alt="Bahan Cotton Combed"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter">Cotton Combed
                            </h3>
                            <div
                                class="space-y-3 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Poin 1 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Bahan 100% katun</span>
                                </div>
                                <!-- Poin 2 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Bahan nyaman dipakai</span>
                                </div>
                                <!-- Poin 3 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Menyerap keringat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Column 4: Cotton Bamboo Card -->
                <div
                    class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ asset('storage/site-assets/bahan cotton bamboo.webp') }}"
                                alt="Bahan Cotton Bamboo"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-black mb-3 uppercase tracking-tighter">Cotton Bamboo
                            </h3>
                            <div
                                class="space-y-3 mt-4 text-xs font-semibold text-slate-600 border-t border-slate-100 pt-4 text-left pl-1">
                                <!-- Poin 1 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Super lembut</span>
                                </div>
                                <!-- Poin 2 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Antibakteri alami</span>
                                </div>
                                <!-- Poin 3 -->
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-zipzap-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Bahan adem</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7.6 Alur Pemesanan Section (Horizontal Timeline Layout) -->
    <section id="alur-pemesanan" class="py-24 bg-white relative overflow-hidden border-b border-slate-100">
        <!-- Glow accents -->
        <div class="absolute top-1/2 left-0 -translate-y-1/2 w-72 h-72 bg-red-50/50 rounded-full blur-3xl -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span
                    class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                    Alur Pemesanan
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                    style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                    Proses Pemesanan yang<br> <span class="text-zipzap-red italic">Mudah & Terstruktur</span>
                </h2>
            </div>

            <!-- Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div
                    class="group bg-slate-50/50 rounded-3xl p-6 border border-slate-100 hover:border-red-100 hover:bg-white hover:shadow-xl transition-all duration-300 w-full flex flex-col justify-between">
                    <div>
                        <h3
                            class="text-base font-black text-slate-900 mb-3 uppercase tracking-tight group-hover:text-zipzap-red transition-colors flex items-baseline gap-2">
                            <span class="text-2xl font-black text-zipzap-red leading-none select-none">1.</span>
                            <span class="leading-none pt-0.5">Konsultasi & Desain</span>
                        </h3>
                        <p class="text-slate-600 text-xs leading-relaxed font-medium">
                            Konsultasikan kebutuhan bahan, kuantitas, detail desain, dan estimasi biaya secara gratis
                            bersama tim sales kami.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div
                    class="group bg-slate-50/50 rounded-3xl p-6 border border-slate-100 hover:border-red-100 hover:bg-white hover:shadow-xl transition-all duration-300 w-full flex flex-col justify-between">
                    <div>
                        <h3
                            class="text-base font-black text-slate-900 mb-3 uppercase tracking-tight group-hover:text-zipzap-red transition-colors flex items-baseline gap-2">
                            <span class="text-2xl font-black text-zipzap-red leading-none select-none">2.</span>
                            <span class="leading-none pt-0.5">DP & Approval</span>
                        </h3>
                        <p class="text-slate-600 text-xs leading-relaxed font-medium">
                            Pembayaran uang muka (DP) dilanjutkan pembuatan approval desain mockup sebelum proses produksi
                            massal dimulai.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div
                    class="group bg-slate-50/50 rounded-3xl p-6 border border-slate-100 hover:border-red-100 hover:bg-white hover:shadow-xl transition-all duration-300 w-full flex flex-col justify-between">
                    <div>
                        <h3
                            class="text-base font-black text-slate-900 mb-3 uppercase tracking-tight group-hover:text-zipzap-red transition-colors flex items-baseline gap-2">
                            <span class="text-2xl font-black text-zipzap-red leading-none select-none">3.</span>
                            <span class="leading-none pt-0.5">Produksi & QC</span>
                        </h3>
                        <p class="text-slate-600 text-xs leading-relaxed font-medium">
                            Kaos diproduksi sesuai approval dan melewati tahap Quality Control (QC) ketat untuk menjamin
                            hasil terbaik.
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div
                    class="group bg-slate-50/50 rounded-3xl p-6 border border-slate-100 hover:border-red-100 hover:bg-white hover:shadow-xl transition-all duration-300 w-full flex flex-col justify-between">
                    <div>
                        <h3
                            class="text-base font-black text-slate-900 mb-3 uppercase tracking-tight group-hover:text-zipzap-red transition-colors flex items-baseline gap-2">
                            <span class="text-2xl font-black text-zipzap-red leading-none select-none">4.</span>
                            <span class="leading-none pt-0.5">Pelunasan & Kirim</span>
                        </h3>
                        <p class="text-slate-600 text-xs leading-relaxed font-medium">
                            Pengecekan foto hasil produksi jadi, dilanjutkan pelunasan tagihan dan pengiriman pesanan ke
                            alamat Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Form Section  -->
    @include('components.section.contact-ads-kaos-custom-jakarta')


    <!-- 9. Testimonials (Stand-alone from components/section/testimonials.blade.php) -->
    <!-- Testimonial Section -->
    <section id="testimoni" class="py-24 bg-white overflow-hidden relative">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-zipzap-red opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-zipzap-red opacity-10 blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                <!-- Text Intro -->
                <div class="lg:col-span-4 mb-12 lg:mb-0">
                    <span
                        class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                        Testimoni Client
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                        style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                        Apa <span class="text-zipzap-red italic">Kata Client?</span>
                    </h2>
                    <p class="mt-4 text-base text-slate-600 leading-relaxed font-medium">
                        Pengalaman beberapa client yang telah mempercayakan produksi kaos event kepada Zipzap untuk berbagai
                        kebutuhan perusahaan, organisasi, maupun event.
                    </p>
                    <div class="mt-8 flex gap-4" x-data="{}">
                        <button
                            @click="document.getElementById('testimonial-slider').scrollBy({left: -350, behavior: 'smooth'})"
                            aria-label="Slide testimonial ke kiri"
                            class="w-12 h-12 rounded-full border border-slate-200 bg-white text-slate-600 flex items-center justify-center hover:bg-zipzap-red hover:text-white hover:border-transparent shadow-sm transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button
                            @click="document.getElementById('testimonial-slider').scrollBy({left: 350, behavior: 'smooth'})"
                            aria-label="Slide testimonial ke kanan"
                            class="w-12 h-12 rounded-full border border-slate-200 bg-white text-slate-600 flex items-center justify-center hover:bg-zipzap-red hover:text-white hover:border-transparent shadow-sm transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Cards -->
                <div id="testimonial-slider"
                    class="lg:col-span-8 flex gap-6 overflow-x-auto scroll-smooth pb-8 snap-x hide-scrollbar">

                    <!-- Card 1: Andi Amir Esport -->
                    <div
                        class="snap-center shrink-0 w-80 sm:w-96 bg-white rounded-3xl p-8 border border-slate-100 shadow-xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center mb-6 text-zipzap-red">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <p class="text-slate-600 mb-8 leading-relaxed text-sm">
                                Waktu itu kegiatan sisa 5 hari tapi baju kepanitiaan belum ada. Untung Zipzap menyanggupi
                                membuat baju sebelum kegiatan dimulai. Pengiriman dari Jogja ke Kalimantan Timur, dan
                                Alhamdulillah baju sudah tiba sebelum hari H.
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Andi+Amir+Esport&background=random"
                                alt="Avatar" class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <p class="text-slate-900 font-bold">Andi Amir Esport</p>
                            </div>
                        </div>
                    </div>
                    <!-- Card 3: Yusup Wilman -->
                    <div
                        class="snap-center shrink-0 w-80 sm:w-96 bg-white rounded-3xl p-8 border border-slate-100 shadow-xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center mb-6 text-zipzap-red">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <p class="text-slate-600 mb-8 leading-relaxed text-sm">
                                Alhamdulillah kaos seragam selesai tepat waktu.. Kurang lebih 1 minggu pesanan selesai..
                                Pake bahan Combed 30s nyaman dipakai.. Jaitan dan sablon sangat rapih.. Ukuran kaos panjang,
                                lebar, panjang tangan sesuai ukuran badan orang Indonesia.. Masalah harga saya konsultasi
                                disesuaikan dengan budget. Pelayanan sangat memuaskan.
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Yusup+Wilman&background=random" alt="Avatar"
                                class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <p class="text-slate-900 font-bold">Yusup Wilman</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Sun East -->
                    <div
                        class="snap-center shrink-0 w-80 sm:w-96 bg-white rounded-3xl p-8 border border-slate-100 shadow-xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center mb-6 text-zipzap-red">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <p class="text-slate-600 mb-8 leading-relaxed text-sm">
                                Kualitas bahan yang digunakan sangat baik dan nyaman dipakai. Pelayanannya cepat, tepat, dan
                                profesional. Sangat direkomendasikan.
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <img src="https://ui-avatars.com/api/?name=Sun+East&background=random" alt="Avatar"
                                class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <p class="text-slate-900 font-bold">Sun East</p>
                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-20">

            <div class="relative w-full pb-12" x-data="{
                isDown: false,
                lastX: 0,
                isHovered: false,
                autoScrollInterval: null,
                init() {
                    this.startAutoScroll();
                },
                startAutoScroll() {
                    if (this.autoScrollInterval) cancelAnimationFrame(this.autoScrollInterval);
                    const scrollStep = () => {
                        if (!this.isDown && !this.isHovered && this.$refs.slider) {
                            this.$refs.slider.scrollLeft += 1;
                            this.checkLoop();
                        }
                        this.autoScrollInterval = requestAnimationFrame(scrollStep);
                    };
                    this.autoScrollInterval = requestAnimationFrame(scrollStep);
                },
                checkLoop() {
                    const slider = this.$refs.slider;
                    if (!slider || slider.children.length < 12) return;
            
                    // Measure exact width of one set: distance from item 0 to item 6
                    const setWidth = slider.children[6].offsetLeft - slider.children[0].offsetLeft;
            
                    if (slider.scrollLeft >= setWidth) {
                        slider.scrollLeft -= setWidth;
                    } else if (slider.scrollLeft <= 0) {
                        slider.scrollLeft += setWidth;
                    }
                },
                startDragging(e) {
                    this.isDown = true;
                    cancelAnimationFrame(this.autoScrollInterval);
                    const pageX = e.pageX || (e.touches && e.touches[0].pageX);
                    this.lastX = pageX;
                    this.$refs.slider.classList.add('cursor-grabbing');
                },
                stopDragging() {
                    this.isDown = false;
                    this.$refs.slider.classList.remove('cursor-grabbing');
                    this.startAutoScroll();
                },
                drag(e) {
                    if (!this.isDown) return;
                    e.preventDefault();
                    const pageX = e.pageX || (e.touches && e.touches[0].pageX);
                    const deltaX = pageX - this.lastX;
                    this.$refs.slider.scrollLeft -= deltaX * 1.5;
                    this.lastX = pageX;
                    this.checkLoop();
                }
            }">
                <div x-ref="slider" @mouseenter="isHovered = true" @mouseleave="isHovered = false; stopDragging()"
                    @mousedown="startDragging" @mouseup="stopDragging" @mousemove="drag" @touchstart="startDragging"
                    @touchend="stopDragging" @touchmove="drag"
                    class="flex gap-6 overflow-x-auto pb-4 hide-scrollbar [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none] relative z-0 cursor-grab select-none">
                    <!-- Gallery Item 1 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset('storage/site-assets/setda-diy.webp') }}" alt="Setda DIY"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="400" height="300" loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900">Setda DIY</p>
                        </div>
                    </div>

                    <!-- Gallery Item 2 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset('storage/site-assets/wika.webp') }}" alt="Event Run"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="400" height="300" loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900">PT Wijaya Karya</p>
                        </div>
                    </div>

                    <!-- Gallery Item 3 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset('storage/site-assets/kemenkes-binomika.webp') }}" alt="Kemenkes Binomika"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="400" height="300" loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900">Kemenkes Binomika</p>
                        </div>
                    </div>

                    <!-- Gallery Item 4 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset('storage/site-assets/mts-rembang.webp') }}" alt="MTS Rembang"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="400" height="300" loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900">Outing MTs Rembang</p>
                        </div>
                    </div>

                    <!-- Gallery Item 5 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset('storage/site-assets/hijrah-food.webp') }}" alt="Hijrah Food"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="400" height="300" loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900">Hijrah Food Group</p>
                        </div>
                    </div>

                    <!-- Gallery Item 6 -->
                    <div class="w-[22rem] flex-shrink-0 bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset('storage/site-assets/zeodda-indonesia.webp') }}" alt="Zeodda Indonesia"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="400" height="300" loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900">Zeodda Indonesia</p>
                        </div>
                    </div>

                    <!-- CLONED ITEMS FOR INFINITE LOOP -->
                    <!-- Cloned Item 1 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group"
                        aria-hidden="true">
                        <div
                            class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset('storage/site-assets/setda-diy.webp') }}" alt="Setda DIY"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900 pointer-events-none">Setda DIY</p>
                        </div>
                    </div>

                    <!-- Cloned Item 2 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group"
                        aria-hidden="true">
                        <div
                            class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset('storage/site-assets/wika.webp') }}" alt="Event Run"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900 pointer-events-none">PT Wijaya Karya</p>
                        </div>
                    </div>

                    <!-- Cloned Item 3 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group"
                        aria-hidden="true">
                        <div
                            class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset('storage/site-assets/iapmo.webp') }}" alt="IAPMO Indonesia"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900 pointer-events-none">IAPMO Indonesia</p>
                        </div>
                    </div>

                    <!-- Cloned Item 4 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group"
                        aria-hidden="true">
                        <div
                            class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset('storage/site-assets/kemenkes-binomika.webp') }}" alt="Kemenkes Binomika"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900 pointer-events-none">Kemenkes Republik Indonesia</p>
                        </div>
                    </div>

                    <!-- Cloned Item 5 -->
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group"
                        aria-hidden="true">
                        <div
                            class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset('storage/site-assets/hijrah-food.webp') }}" alt="Hijrah Food"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900 pointer-events-none">Hijrah Food Group</p>
                        </div>
                    </div>

                    <!-- Cloned Item 6 -->
                    <div class="w-[22rem] flex-shrink-0 bg-white p-4 rounded-3xl border border-slate-100 group"
                        aria-hidden="true">
                        <div
                            class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset('storage/site-assets/zeodda-indonesia.webp') }}" alt="Customer Result 6"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div
                                class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <p class="font-bold text-slate-900 pointer-events-none">Zeodda Indonesia</p>
                        </div>
                    </div>
                </div>
            </div>
    </section>


    <!-- 10. FAQ  -->
    <section id="faq" class="py-24 bg-white relative overflow-hidden">
        <!-- Dot Pattern Ornament -->
        <div class="absolute top-10 left-10 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(#CA0000 2px, transparent 2px); background-size: 20px 20px; width: 200px; height: 200px;">
        </div>
        <div class="absolute bottom-10 right-10 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(#CA0000 2px, transparent 2px); background-size: 20px 20px; width: 200px; height: 200px;">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span
                    class="inline-flex items-center rounded-full bg-red-50 border border-red-100/50 px-4 py-1.5 text-xs font-bold tracking-widest text-zipzap-red uppercase mb-4">
                    Pertanyaan Populer
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 tracking-tight"
                    style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2;">
                    Frequently Asked <span class="text-zipzap-red italic">Questions</span>
                </h2>
            </div>
            <!-- FAQ Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start" x-data="{ active: null }">

                <!-- Left Column -->
                <div class="space-y-4">
                    <!-- FAQ Item 1 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 1 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 1 ? active = 1 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 1 ? 'text-zipzap-red' : 'text-[#425466]'">Berapa minimal order (MOQ)
                                untuk kaos custom?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 1, 'text-slate-400': active !== 1 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 1" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Minimal order kami adalah 150 pcs per desain. Ketentuan ini berlaku untuk memastikan
                                efisiensi produksi sekaligus harga terbaik untuk perusahaan Anda.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 2 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 2 ? active = 2 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 2 ? 'text-zipzap-red' : 'text-[#425466]'">Berapa lama waktu produksi kaos
                                event?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 2, 'text-slate-400': active !== 2 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 2" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Estimasi produksi 3-5 hari kerja, dengan kapasitas hingga 1000 pcs/hari untuk pesanan skala
                                besar.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 3 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 3 ? active = 3 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 3 ? 'text-zipzap-red' : 'text-[#425466]'">Apakah bisa request desain
                                khusus sesuai logo atau tema event?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 3, 'text-slate-400': active !== 3 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 3" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Bisa. Kami sediakan mock-up desain terlebih dahulu sebelum naik ke produksi massal.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 4 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 4 ? active = 4 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 4 ? 'text-zipzap-red' : 'text-[#425466]'">Apakah ada garansi jika kaos
                                tidak sesuai pesanan?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 4, 'text-slate-400': active !== 4 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 4" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Ya, tersedia garansi produk sesuai pesanan dan garansi ketepatan waktu pengiriman.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <!-- FAQ Item 5 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 5 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 5 ? active = 5 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 5 ? 'text-zipzap-red' : 'text-[#425466]'">Apa saja pilihan bahan dan
                                teknik sablon/bordir yang tersedia?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 5, 'text-slate-400': active !== 5 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 5" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Tersedia PE Soft, Cotton Combed, dan Cotton Bamboo, dengan pilihan sablon Rubber/DTF atau
                                bordir.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 6 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 6 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 6 ? active = 6 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 6 ? 'text-zipzap-red' : 'text-[#425466]'">Apakah menerima pengiriman di
                                Jakarta?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 6, 'text-slate-400': active !== 6 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 6" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Ya, kami melayani pengiriman untuk perusahaan di Jakarta.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 7 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 7 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 7 ? active = 7 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 7 ? 'text-zipzap-red' : 'text-[#425466]'">Bagaimana cara memulai
                                pemesanan?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 7, 'text-slate-400': active !== 7 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 7" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Klik "Minta Penawaran", lalu konsultasikan jumlah, desain, and bahan dengan tim kami.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 8 -->
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === 8 ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== 8 ? active = 8 : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === 8 ? 'text-zipzap-red' : 'text-[#425466]'">Apakah ada diskon untuk
                                pemesanan jumlah besar?</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === 8, 'text-slate-400': active !== 8 }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === 8" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                Ya, semakin banyak jumlah pesanan, semakin kompetitif harga per pcs.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. Section CTA -->
    <section id="cta-bottom" class="py-16 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="relative rounded-[2.5rem] p-10 md:p-16 overflow-hidden shadow-2xl bg-zipzap-dark text-white">
                <!-- Glow effects inside the card -->
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-red-500/10 rounded-full blur-3xl pointer-events-none">
                </div>
                <div
                    class="absolute -bottom-24 -left-24 w-80 h-80 bg-red-500/5 rounded-full blur-3xl pointer-events-none">
                </div>

                <div class="relative z-10 max-w-3xl mx-auto text-center">
                    <span
                        class="inline-flex items-center rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold tracking-widest text-red-400 uppercase mb-6"
                        style="background: rgba(255, 255, 255, 0.08); color: #f87171;">
                        Konsultasi Sekarang
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold font-black tracking-tight mb-6"
                        style="font-size: clamp(24px, 3.2vw, 42px); line-height: 1.2; color: #ffffff;">
                        Temukan Vendor Kaos Event yang <br>Siap Menjadi <span class="text-zipzap-red italic">Partner
                            Anda</span>
                    </h2>
                    <p class="text-slate-300 text-sm md:text-base leading-relaxed font-medium mb-10 max-w-2xl mx-auto"
                        style="color: #cbd5e1;">
                        Percayakan kebutuhan kaos event perusahaan Anda kepada Zipzap. Kami siap menjadi partner produksi
                        dengan komunikasi yang responsif, kualitas yang konsisten, dan komitmen menyelesaikan pesanan tepat
                        waktu agar acara Anda berjalan tanpa hambatan.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                        <a href="https://wa.me/{{ $settings['whatsapp'] ?? '6281911377827' }}?text=Halo+Tim+Konveksi+Jakarta%2C+saya+mau+konsultasi+terkait+kaos+custom+dengan+detail+pesanan%0ANama+%3A%0APerusahaan%2FInstansi+%3A%0AWilayah+%3A%0AJumlah+Pesanan+%3A"
                            class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-zipzap-red hover:bg-zipzap-redlight text-white font-black text-xs uppercase tracking-widest rounded-2xl transition-all shadow-md w-full sm:w-auto">
                            Konsultasi via Whatsapp
                        </a>
                        <a href="#product"
                            class="inline-flex items-center justify-center gap-3 px-8 py-4 border border-white/20 hover:bg-white/10 text-white font-black text-xs uppercase tracking-widest rounded-2xl transition-all w-full sm:w-auto">
                            Lihat Hasil Produksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. Custom Marketing Footer (Stand-alone) -->
    <footer class="bg-zipzap-dark text-white py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 border-b border-slate-800 pb-8 mb-8">
                <!-- Column 1: Logo & Brief Description -->
                <div class="text-center md:text-left">
                    <img src="{{ asset('storage/site-assets/logo-zipzap.webp') }}" alt="Zipzap Logo"
                        class="w-12 h-12 mx-auto md:mx-0 brightness-0 invert">
                    <p class="text-slate-400 text-xs mt-4 leading-relaxed mx-auto md:mx-0">
                        Zipzap Corporation berdiri sejak 2015 sebagai spesialis konveksi pakaian berkualitas tinggi di Indonesia. Kami memproduksi kaos event, seragam komunitas, kaos promosi, dan merchandise custom premium dengan jaminan garansi tepat waktu.
                    </p>
                </div>

                <!-- Column 2: Tengah -->
                <div class="flex flex-col gap-4 text-left">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 hover:bg-white/10 transition-colors">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-zipzap-red/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-1.5">Representative Office Jakarta</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Jl. Bintaro Tengah No.45 Blok N2, RT.3/RW.8, Bintaro, Kec. Pesanggrahan, Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12330</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 hover:bg-white/10 transition-colors">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-zipzap-red/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-1.5">Production Center</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Jl. Menayu Lor No.112, Tirtonirmolo, Kec. Kasihan, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55181</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Column 3: Kanan -->
                <div class="flex flex-col gap-4 text-left">

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 hover:bg-white/10 transition-colors">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-zipzap-red/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-1.5">Showroom Jakarta Utara</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Jl. Plumpang Semper No.21, RT.8/RW.1, Tugu Selatan, Kec. Koja, Jakarta Utara, Daerah Khusus Ibukota Jakarta 14260</p>
                            </div>
                        </div>
                    </div>
                     <div class="bg-white/5 border border-white/10 rounded-2xl p-5 hover:bg-white/10 transition-colors">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-zipzap-red/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-1.5">Showroom Bogor</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Permata Bogor Residence No.9 Blok B8, Cilebut Barat, Kec. Sukaraja, Kab. Bogor, Jawa Barat 16710</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="flex flex-col md:flex-row justify-center items-center gap-4 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
                <p>&copy; {{ date('Y') }} Zipzap <span class="italic">Corporation</span>. All Rights Reserved</p>

            </div>
        </div>
    </footer>
@endsection

@push('js')
    {{-- Swiper.js (Handled globally in marketing.blade.php) --}}
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
@endpush
