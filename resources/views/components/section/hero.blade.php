<!-- Hero Section Structure -->
<section class="relative bg-slate-50/50 pt-24 pb-12 lg:pt-32 lg:pb-24 overflow-hidden" 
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pb-12 lg:pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-8 lg:gap-x-16 gap-y-6 lg:gap-y-2 items-center">

            <!-- 1. Left Content (Text) -->
            <div class="lg:col-span-6 order-2 lg:order-1 text-center lg:text-left">
                <!-- Badge -->
                <div
                    class="hidden md:inline-flex items-center px-4 py-1.5 rounded-full bg-red-50 text-zipzap-red font-semibold text-sm mb-6 border border-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 mr-2">
                        <path fill-rule="evenodd"
                            d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.498 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549a4.49 4.49 0 0 1-3.498-1.307 4.491 4.491 0 0 1-1.307-3.497A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.498a4.49 4.49 0 0 1 3.498-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z"
                            clip-rule="evenodd" />
                    </svg>
                    Vendor Seragam Perusahaan
                </div>

                @php
                    $rawTitle = $settings['hero_title'] ?? 'Bikin Kaos & Polo <span>Custom</span> Lebih Mudah!';
                    $formattedTitle = preg_replace(
                        '/<span[^>]*>/',
                        '<span class="text-transparent bg-clip-text bg-gradient-to-r from-zipzap-red to-red-500">',
                        $rawTitle,
                    );
                @endphp
                <h1
                    class="text-4xl tracking-tight font-black text-slate-900 sm:text-5xl md:text-6xl lg:text-[4rem] lg:leading-[1.1]">
                    {!! $formattedTitle !!}
                </h1>

                <p
                    class="mt-4 lg:mt-8 text-lg text-slate-500 sm:mt-5 sm:text-xl sm:max-w-xl sm:mx-auto md:mt-5 lg:mx-0 leading-relaxed">
                    {{ $settings['hero_subtitle'] ?? 'Jasa konveksi dengan mengedepankan kualitas diimbangi kecepatan proses. Garansi produk jika tidak sesuai pesanan, and Garansi Ketepatan Waktu.' }}
                </p>
            </div>

            <!-- 2. Right Content (Image) -->
            <div class="lg:col-span-6 lg:row-span-2 order-1 lg:order-2 lg:mt-0 relative w-full flex justify-center lg:justify-end">

                <!-- Background Geometric Shapes -->
                <div class="absolute -top-10 -right-10 w-64 h-64 bg-red-50/50 rounded-full blur-3xl -z-10">
                </div>
                <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -z-10">
                </div>

                <!-- Main Hero Image Area -->
                <div
                    class="relative mx-auto w-full flex items-center justify-center transform hover:scale-[1.02] lg:translate-y-8 transition-transform duration-500">
                    <img src="{{ isset($settings['hero_banner']) ? asset('storage/' . $settings['hero_banner']) : asset('storage/site-assets/sectioncore.webp') }}"
                        alt="Zipzap Konveksi"
                        class="w-full h-auto max-h-[520px] object-contain drop-shadow-[0_25px_40px_rgba(0,0,0,0.15)]"
                        width="800" height="520"
                        fetchpriority="high" decoding="async">

                    <!-- Floating Card 1 -->
                    <div
                        class="absolute bottom-2 left-0 md:bottom-8 md:-left-2 lg:bottom-12 lg:left-0 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-3 md:p-3.5 flex items-center gap-2.5 md:gap-3 border border-white/50 animate-float z-30">
                        <div class="bg-green-100/80 p-2 rounded-xl text-zipzap-green">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] md:text-xs font-bold text-slate-900 leading-tight">Jaminan 100%</p>
                            <p class="text-[8px] md:text-[9px] uppercase tracking-wider font-bold text-slate-400 leading-tight">Tepat
                                Waktu & Berkualitas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Bottom Content (Buttons) -->
            <div class="lg:col-span-6 order-3 mt-6 lg:mt-4 flex flex-row items-center gap-2 lg:gap-4 relative z-20">
                <div class="flex-1">
                    <button @click="openModal('company_profile')" type="button"
                        class="w-full flex items-center justify-center px-3 py-2.5 sm:px-6 sm:py-3 border border-transparent text-[11px] sm:text-sm font-bold rounded-full text-white bg-zipzap-red hover:bg-red-700 transition-all shadow-lg shadow-red-500/20 hover:shadow-red-500/40 transform hover:-translate-y-0.5">
                        <span class="truncate">Lihat Company Profile</span>
                        <svg class="ml-1 w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </button>
                </div>
                <div class="flex-1">
                    <button @click="openModal('proposal')" type="button"
                        class="w-full flex items-center justify-center px-3 py-2.5 sm:px-6 sm:py-3 border-2 border-slate-200 text-[11px] sm:text-sm font-bold rounded-full text-slate-700 bg-white hover:bg-slate-50 transition-all hover:border-slate-300">
                        Lihat Proposal
                    </button>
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
                                <h3 class="text-xl font-extrabold text-slate-900" x-text="activeSource === 'company_profile' ? 'Download Company Profile' : 'Download Proposal Zipzap'"></h3>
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
                            <p class="text-sm text-slate-500 mb-6">File sedang dibuka di tab baru. Jika tidak terbuka otomatis, klik tombol di bawah.</p>
                            <a :href="downloadLink" target="_blank"
                                class="inline-flex items-center px-6 py-3 bg-zipzap-red text-white font-bold rounded-xl hover:bg-red-700 transition-all shadow-lg shadow-red-200 gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Buka File
                            </a>
                            <button @click="resetModal()" class="block w-full mt-3 text-sm text-slate-400 hover:text-slate-600 font-bold">Tutup</button>
                        </div>
                    </div>
                </div>
                </template>
            </div>
        </div>
    </div>

    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 lg:-mt-4 mb-10 lg:mb-14">
        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-50 p-6 sm:p-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-2 gap-y-8 items-center">

                <!-- Item 1: Produksi per Tahun -->
                <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-blue-50 rounded-full flex-shrink-0 flex items-center justify-center text-blue-500">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                            x-data="{ count: 0, target: 300000 }"
                            x-init="
                                let observer = new IntersectionObserver((entries) => {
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
                                observer.observe($el);
                            ">
                            <span class="text-base sm:text-lg font-black">›</span>
                            <span x-text="count.toLocaleString('id-ID')">0</span>
                        </p>
                        <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Produksi per Tahun</p>
                    </div>
                </div>

                <!-- Item 2: Pelanggan Puas -->
                <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-red-50 rounded-full flex-shrink-0 flex items-center justify-center text-zipzap-red">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                            x-data="{ count: 0, target: 3500 }"
                            x-init="
                                let observer = new IntersectionObserver((entries) => {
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
                                observer.observe($el);
                            ">
                            <span class="text-base sm:text-lg font-black">›</span>
                            <span x-text="count.toLocaleString('id-ID')">0</span>
                        </p>
                        <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Pelanggan Puas</p>
                    </div>
                </div>

                <!-- Item 3: Pengalaman Industri -->
                <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-green-50 rounded-full flex-shrink-0 flex items-center justify-center text-zipzap-green">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                            x-data="{ count: 0, target: 15 }"
                            x-init="
                                let observer = new IntersectionObserver((entries) => {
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
                                observer.observe($el);
                            ">
                            <span class="text-base sm:text-lg font-black">›</span>
                            <span x-text="count">0</span> Tahun
                        </p>
                        <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Pengalaman Industri</p>
                    </div>
                </div>

                <!-- Item 4: Garansi Produk -->
                <div class="flex flex-col items-center text-center sm:flex-row sm:text-left gap-3 sm:gap-4 px-2">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-purple-50 rounded-full flex-shrink-0 flex items-center justify-center text-purple-500">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center justify-center sm:justify-start gap-1.5"
                            x-data="{ count: 0, target: 100 }"
                            x-init="
                                let observer = new IntersectionObserver((entries) => {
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
                                observer.observe($el);
                            ">
                            <span x-text="count">0</span>%
                        </p>
                        <p class="text-[10px] sm:text-sm text-slate-600 font-medium leading-tight">Garansi Produk</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
