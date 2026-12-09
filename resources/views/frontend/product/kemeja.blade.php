@extends('layout.frontend')

@section('title', $settings['seo_product_kemeja_title'] ?? 'Produk Kemeja Kerja & Seragam Premium - Zipzap Corporation')
@section('meta_description', $settings['seo_product_kemeja_description'] ??
    'Bikin kemeja custom partai besar dengan proses produksi cepat, jaminan tepat waktu, dan
    kualitas jahitan premium. Jaminan garansi 100% dari Zipzap Corporation.')
@section('meta_keywords', 'produksi kemeja custom, konveksi kemeja, vendor kemeja kerja, bikin seragam pdh pdl, kemeja instansi')

@push('meta')
@php
    $currentUrl = url()->current();
    $itemListElements = [];
    foreach($products as $index => $item) {
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('product.show', [$category->slug, $item->slug]),
            'name' => strip_tags($item->title)
        ];
    }
    $schemaKemeja = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $currentUrl . '#webpage',
                'url' => $currentUrl,
                'name' => 'Katalog Produksi ' . ($category->name ?? 'Kemeja') . ' - Konveksi Jakarta',
                'keywords' => 'produksi kemeja custom, konveksi kemeja, seragam kantor kemeja, bikin kemeja pdh pdl, vendor kemeja bordir',
                'isPartOf' => [ '@id' => 'https://konveksijakarta.co.id/#website' ],
                'mainEntity' => [ '@id' => $currentUrl . '#itemlist' ]
            ],
            [
                '@type' => 'ItemList',
                '@id' => $currentUrl . '#itemlist',
                'itemListElement' => $itemListElements
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaKemeja !!}
</script>
@endpush

    @push('css')
        <style>
            .bg-dots-pattern {
                background-image: radial-gradient(rgba(0, 0, 0, 0.05) 1.5px, transparent 1.5px);
                background-size: 24px 24px;
            }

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
                box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
                transition: all 0.5s ease;
            }

            .collage-img:hover {
                transform: scale(1.05) translateY(-10px);
                z-index: 50;
            }

            .img-1 {
                width: 60%;
                height: 70%;
                top: 0;
                left: 0;
                z-index: 20;
            }

            .img-2 {
                width: 55%;
                height: 65%;
                bottom: 0;
                right: 0;
                z-index: 10;
            }

            .img-3 {
                width: 45%;
                height: 55%;
                top: 15%;
                right: 15%;
                z-index: 30;
            }

            .img-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, transparent 60%, rgba(239, 68, 68, 0.1));
                pointer-events: none;
            }

            @@keyframes bounce-horizontal {

                0%,
                100% {
                    transform: translateX(0);
                }

                50% {
                    transform: translateX(10px);
                }
            }

            .animate-bounce-horizontal {
                animation: bounce-horizontal 1s infinite;
            }
        </style>
    @endpush

@section('content')


    <!-- Section 1: Hero (Tinggi & Ruang Vertikal Sama Persis dengan Beranda) -->
    <section class="hero-standard relative w-full min-h-[85vh] lg:min-h-[750px] xl:min-h-[780px] flex items-center bg-white overflow-hidden pt-28 pb-16 lg:py-32"
            x-data="{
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
                    } catch (e) { console.error(e); }
                    finally { this.isSubmitting = false; }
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
        <div class="absolute top-0 right-0 w-1/3 h-full bg-slate-50/50 -skew-x-12 translate-x-1/2"></div>
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                <div class="lg:col-span-7">
                    <div
                        class="inline-flex items-center px-4 py-1.5 rounded-full bg-red-50 text-zipzap-red font-semibold text-sm mb-6 border border-red-100">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 mr-2">
                            <path fill-rule="evenodd"
                                d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.498 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.307 4.491 4.491 0 0 1-1.307-3.497A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.498 4.49 4.49 0 0 1 3.498-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z"
                                clip-rule="evenodd" />
                        </svg>
                        Vendor Seragam Perusahaan
                    </div>
                    <h1
                        class="text-4xl sm:text-6xl font-black text-slate-900 leading-[1.1] mb-8 uppercase tracking-tighter">
                        Produksi {{ $category->name }} <br>
                        <span class="text-zipzap-red">Profesional & Berkualitas</span>
                    </h1>
                    <p class="text-slate-500 text-lg mb-10 max-w-xl leading-relaxed">
                        Solusi terbaik untuk seragam kantor, PDH, and kemeja organisasi. Kami menghadirkan kemeja dengan
                        potongan presisi, bahan kain Drill/Oxford pilihan, and durabilitas tinggi.
                    </p>
                    <div class="grid grid-cols-2 gap-6 mb-12">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-red-100 text-zipzap-red p-1 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Jahitan Berkualitas</h4>
                                <p class="text-xs text-slate-400">Rapi, kuat, and presisi</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-red-100 text-zipzap-red p-1 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Bahan Premium</h4>
                                <p class="text-xs text-slate-400">Banyak pilihan warna & merk</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-red-100 text-zipzap-red p-1 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Produksi Tepat Waktu</h4>
                                <p class="text-xs text-slate-400">Jaminan deadline terpenuhi</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-red-100 text-zipzap-red p-1 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Gratis Sampel</h4>
                                <p class="text-xs text-slate-400">Khusus order partai besar</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-6 mt-6">
                        <div class="flex flex-row items-center gap-2 lg:gap-4 relative z-20 justify-start lg:max-w-md w-full">
                            <div class="flex-1">
                                <button type="button" @click="openModal('warna_kemeja')"
                                    class="w-full flex items-center justify-center px-3 py-2.5 sm:px-6 sm:py-3 border border-transparent text-[11px] sm:text-sm font-bold rounded-full text-white bg-zipzap-red hover:bg-red-700 transition-all shadow-lg shadow-red-500/20 hover:shadow-red-500/40 transform hover:-translate-y-0.5">
                                    <span class="truncate">Warna Kain</span>
                                    <svg class="ml-1 w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="flex-1">
                                <button type="button" @click="openModal('size_chart_kemeja')"
                                    class="w-full flex items-center justify-center px-3 py-2.5 sm:px-6 sm:py-3 border-2 border-slate-200 text-[11px] sm:text-sm font-bold rounded-full text-slate-700 bg-white hover:bg-slate-50 transition-all hover:border-slate-300 transform hover:-translate-y-0.5">
                                    Size Chart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Lead Capture Modal -->
                    <template x-teleport="body">
                    <div x-show="showModal" x-cloak
                        class="fixed inset-0 z-[999] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
                        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                        <div @click.away="resetModal()" class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 relative"
                            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                            
                            <button @click="resetModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
    
                            <!-- Before Submit -->
                            <div x-show="!submitted">
                                <div class="text-center mb-6">
                                    <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-7 h-7 text-zipzap-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <h3 class="text-xl font-extrabold text-slate-900" x-text="activeSource.includes('warna') ? 'Download Pilihan Warna' : 'Download Size Chart'"></h3>
                                    <p class="text-sm text-slate-500 mt-1">Isi data singkat untuk melanjutkan download</p>
                                </div>
                                <form @submit.prevent="submitLead()" class="space-y-3">
                                    <div>
                                        <label for="lead_name" class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                        <input id="lead_name" type="text" x-model="leadName" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="lead_institution" class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">Instansi / Perusahaan</label>
                                        <input id="lead_institution" type="text" x-model="leadInstitution" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="lead_whatsapp" class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">No. WhatsApp <span class="text-red-500">*</span></label>
                                        <input id="lead_whatsapp" type="text" x-model="leadWhatsapp" required placeholder="08xxxxxxxxxx" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="lead_email" class="block text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-1 ml-1">Email</label>
                                        <input id="lead_email" type="email" x-model="leadEmail" placeholder="email@contoh.com" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-zipzap-red focus:bg-white outline-none transition-all">
                                    </div>
                                    <button type="submit" :disabled="isSubmitting"
                                        class="w-full bg-zipzap-red text-white font-extrabold rounded-xl py-3 hover:bg-red-700 shadow-lg shadow-red-200 transition-all flex justify-center items-center gap-2 mt-2">
                                        <span x-show="!isSubmitting">Download Sekarang</span>
                                        <span x-show="isSubmitting" class="flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            Memproses...
                                        </span>
                                    </button>
                                </form>
                            </div>
    
                            <!-- After Submit - Success -->
                            <div x-show="submitted" class="text-center py-4">
                                <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <h3 class="text-xl font-extrabold text-slate-900 mb-2">Terima Kasih!</h3>
                                <p class="text-sm text-slate-500 mb-6">File sedang didownload. Jika tidak terdownload otomatis, klik tombol di bawah.</p>
                                <a :href="downloadLink" target="_blank"
                                    class="inline-flex items-center px-6 py-3 bg-zipzap-red text-white font-bold rounded-xl hover:bg-red-700 transition-all shadow-lg shadow-red-200 gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Download Manual
                                </a>
                                <button @click="resetModal()" class="block w-full mt-3 text-sm text-slate-400 hover:text-slate-600 font-bold">Tutup</button>
                            </div>
                        </div>
                    </div>
                    </template>
                </div>
                <div class="lg:col-span-5 mt-16 lg:mt-0">
                    <div class="collage-container">
                        <div class="absolute -top-10 -right-10 w-64 h-64 bg-red-100 rounded-full blur-3xl opacity-50 -z-10">
                        </div>
                        <div class="collage-img img-1">
                            <img src="{{ asset('storage/site-assets/produk-kemeja1.webp') }}" class="w-full h-full object-cover"
                                alt="Produksi Kemeja Seragam Zipzap">
                            <div class="img-overlay"></div>
                        </div>
                        <div class="collage-img img-2">
                            <img src="{{ asset('storage/site-assets/produk-kemeja3.webp') }}" class="w-full h-full object-cover"
                                alt="Kemeja Bahan Drill Berkualitas">
                            <div class="img-overlay"></div>
                        </div>
                        <div class="collage-img img-3">
                            <img src="{{ asset('storage/site-assets/produk-kemeja2.webp') }}" class="w-full h-full object-cover"
                                alt="Detail Jahitan Kemeja Rapi">
                            <div class="img-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: How Zipzap Supports Your Needs -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-center mb-16 uppercase">
                Bagaimana <span class="text-zipzap-red">Zipzap</span> Mendukung Kebutuhan Anda
            </h2>

            <div class="grid md:grid-cols-2 gap-12">
                <!-- Left Support -->
                <div class="space-y-6">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="{{ asset('storage/site-assets/blog-kapasitas-besar.webp') }}" class="w-full aspect-video object-cover"
                            alt="Support Zipzap">
                    </div>
                    <div class="text-center md:text-left px-4">
                        <h3 class="text-xl sm:text-2xl font-bold text-zipzap-red mb-4">Produksi lebih efisien dan cepat
                            Partai Besar
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                            Dapatkan solusi seragam kantor and PDH dengan kualitas jahitan standar ekspor. Kami memberikan
                            layanan gratis desain and sampel untuk pemesanan kemeja partai besar.
                        </p>
                    </div>
                </div>

                <!-- Right Support -->
                <div class="space-y-6">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="{{ asset('storage/site-assets/blog-tepat-waktu.webp') }}" class="w-full aspect-video object-cover"
                            alt="Production Zipzap">
                    </div>
                    <div class="text-center md:text-left px-4">
                        <h3 class="text-xl sm:text-2xl font-bold text-zipzap-red mb-4">Produksi Kemeja Tepat Waktu &
                            Bergaransi</h3>
                        <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                            Komitmen kami adalah ketepatan waktu pengiriman karena kami paham pentingnya seragam untuk
                            operasional Anda. Salah ukuran atau jahitan tidak rapi? Tenang,
                            Zipzap memberikan garansi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Section: Gallery -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Galeri Produk</h1>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-2 leading-8 tracking-tight text-slate-900">
                    Produk {{ $category->name }} Pilihan
                </h2>
                <div class="mt-4 max-w-2xl mx-auto">
                    <div class="h-1 w-20 bg-zipzap-red mx-auto rounded-full"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($products as $item)
                    <a href="{{ route('product.show', [$category->slug, $item->slug]) }}"
                        class="group relative bg-slate-50 rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-slate-100 block">
                        <div class="aspect-[4/5] overflow-hidden">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="{{ $item->title }}">
                            @else
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13H5v-2h14v2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-8">
                            <h4
                                class="text-white text-xl font-bold mb-2 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                {{ $item->title }}</h4>
                            <p
                                class="text-slate-200 text-sm translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-75">
                                {{ $item->short_description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>


    <section class="py-24 bg-slate-50 relative overflow-hidden" x-data="{ activeTab: 'kemeja' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Pilihan Harga</h1>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-2 leading-8 tracking-tight text-slate-900">
                    Daftar Harga Layanan Kami
                </h2>
                <div class="mt-4 max-w-2xl mx-auto">
                    <div class="h-1 w-20 bg-zipzap-red mx-auto rounded-full"></div>
                </div>
            </div>
            
            @include('components.section.pricing-kemeja')

        </div>
    </section>

    <!-- Section 5: Best Printing Choices -->
    <section class="py-24 bg-white" x-data="{
        activePrinting: 0,
        printings: [
            { id: 0, name: 'Bordir Komputer', img: 'sablon-bordir.webp', desc: 'Bordir Komputer menggunakan mesin Jepang, sehingga menghasilkan desain presisi, rapi, and benang yang kuat.' },
            { id: 1, name: 'Sablon Rubber', img: 'sablon-rubber.webp', desc: 'Sablon Rubber merupakan teknik sablon manual dengan jenis tinta dari campuran air and karet. Sablon ini perawatannya mudah, bahkan kita bisa menyetrikanya langsung diatas permukaan sablon.' },
            { id: 2, name: 'Sablon DTF', img: 'sablon-dtf.webp', desc: 'Sablon Direct to Fabric (DTF) merupakan teknik sablon yang mampu mencetak desain model foto and gradasi abstrak.' },
        ]
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Jenis Sablon</h1>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-2 leading-8 tracking-tight text-slate-900">
                    Pilihan Sablon Terbaik
                </h2>
                <div class="mt-4 max-w-2xl mx-auto">
                    <div class="h-1 w-20 bg-zipzap-red mx-auto rounded-full"></div>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-16 items-start">
                <!-- Left: Interactive List -->
                <div class="space-y-1">
                    <template x-for="item in printings" :key="item.id">
                        <div class="border-b border-slate-100 last:border-0">
                            <button @click="activePrinting = activePrinting === item.id ? null : item.id"
                                class="w-full text-left py-4 flex items-center justify-between group transition-all"
                                :class="activePrinting === item.id ? 'text-zipzap-red' : 'text-slate-900 hover:text-zipzap-red'">
                                <div class="flex items-center gap-4">
                                    <span class="text-xl font-bold transition-all"
                                        :class="activePrinting === item.id ? 'opacity-100' :
                                            'opacity-0 translate-x-[-10px] group-hover:opacity-50 group-hover:translate-x-0'">+</span>
                                    <span class="text-lg font-black transition-all"
                                        :class="activePrinting === item.id ? 'scale-105' : ''" x-text="item.name"></span>
                                </div>
                            </button>
                            <div x-show="activePrinting === item.id" x-collapse class="overflow-hidden">
                                <p class="pb-6 pl-10 text-slate-500 leading-relaxed text-sm max-w-md" x-text="item.desc">
                                </p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Right: Dynamic Image Display -->
                <div class="relative">
                    <div class="sticky top-32">
                        <div
                            class="relative rounded-[3rem] overflow-hidden shadow-2xl border-4 border-white aspect-[4/3] bg-slate-50">
                            <template x-for="item in printings" :key="item.id">
                                <div x-show="activePrinting === item.id"
                                    x-transition:enter="transition ease-out duration-500"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-300"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0">
                                    <img :src="'{{ asset('storage/site-assets') }}/' + item.img" class="w-full h-full object-cover"
                                        :alt="item.name">
                                </div>
                            </template>
                        </div>

                        <!-- Mini Indicators -->
                        <div class="mt-8 flex justify-center gap-2">
                            <template x-for="item in printings" :key="item.id">
                                <div class="h-1.5 rounded-full transition-all duration-300"
                                    :class="activePrinting === item.id ? 'w-8 bg-zipzap-red' : 'w-2 bg-slate-200'"></div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.section.trusted-by', ['hideFloatingCard' => true])

    @include('components.section.contact-cs3')


@endsection
