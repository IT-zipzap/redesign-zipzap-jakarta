    <!-- ========================================================
         SECTION 5: GALERI HASIL PRODUKSI (HITAM CAMPUR MERAH)
         ======================================================== -->
    @php
        $clientGalleries = [
            [
                'image' => asset('assets/images/galleries/hijrah-food-group-kaos-gathering-zipzap.webp'),
                'title' => 'Hijrah Food Group',
                'subtitle' => 'Kaos Employee Gathering — Talaga Cikeas, Bogor',
                'category' => 'Employee Gathering',
            ],
            [
                'image' => asset('assets/images/galleries/zeodda-indonesia-corporate-gathering-zipzap.webp'),
                'title' => 'Zeodda Indonesia',
                'subtitle' => 'Kaos Corporate Gathering 2025 — Carita Anyer',
                'category' => 'Corporate Gathering',
            ],
            [
                'image' => asset('assets/images/galleries/biro-perekonomian-setda-diy-kaos-custom-zipzap.webp'),
                'title' => 'Biro Perekonomian & SDA Setda DIY',
                'subtitle' => 'Kaos Kombinasi Custom — 13th Anniversary',
                'category' => 'Anniversary Event',
            ],
            [
                'image' => asset('assets/images/galleries/wijaya-karya-seragam-operasional-zipzap.webp'),
                'title' => 'PT Wijaya Karya (Persero) Tbk',
                'subtitle' => 'Seragam Tim Operasional — Dirgahayu ke-64',
                'category' => 'BUMN / Korporat',
            ],
            [
                'image' => asset('assets/images/galleries/iapmo-group-indonesia-seragam-kerja-zipzap.webp'),
                'title' => 'PT IAPMO Group Indonesia',
                'subtitle' => 'Seragam Kerja Tim Testing & Inspection',
                'category' => 'Corporate Team',
            ],
            [
                'image' => asset('assets/images/galleries/corporate-outing-kaos-combed-zipzap.webp'),
                'title' => 'Corporate Outing & Community',
                'subtitle' => 'Kaos Event Outdoor — Cotton Combed Premium',
                'category' => 'Outdoor Outing',
            ],
            [
                'image' => asset('assets/images/galleries/summarecon-outing-kaos-custom-zipzap.webp'),
                'title' => 'Summarecon',
                'subtitle' => 'Kaos Outing & Fun Rafting — Designated Project',
                'category' => 'Corporate Outing',
            ],
            [
                'image' => asset('assets/images/galleries/alumni-fh-undip-89-reuni-akbar-zipzap.webp'),
                'title' => 'Alumni FH Undip 89',
                'subtitle' => 'Kaos Reuni Akbar — Alumni FH Undip 89',
                'category' => 'Reuni & Komunitas',
            ],
            [
                'image' => asset('assets/images/galleries/persada-golf-event-polo-custom-zipzap.webp'),
                'title' => 'Persada',
                'subtitle' => 'Polo Shirt Custom — Persada Golf Event',
                'category' => 'Golf & Corporate Event',
            ],
            [
                'image' => asset('assets/images/galleries/mane-indonesia-seragam-kaos-custom-zipzap.webp'),
                'title' => 'Mane Indonesia',
                'subtitle' => 'Seragam & Kaos Custom — Mane Indonesia',
                'category' => 'Corporate Team',
            ],
        ];
    @endphp
    <style>
        @keyframes homeGalleryMarqueeLeft {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-gallery-marquee {
            display: flex;
            width: max-content;
            animation: homeGalleryMarqueeLeft 42s linear infinite;
            will-change: transform;
        }
        .animate-gallery-marquee:hover,
        .animate-gallery-marquee:focus-within {
            animation-play-state: paused;
        }
        .gallery-marquee-card {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }
        .animate-gallery-marquee:hover .gallery-marquee-card:not(:hover) {
            opacity: 0.62;
            transform: scale(0.98);
        }
    </style>
    <section id="galeri-klien" class="py-16 lg:py-24 relative overflow-hidden bg-gradient-to-b from-[#FFF5F5]/60 via-white to-white border-t border-gray-200/70">
        <!-- Ambient Subtle Glow -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[650px] h-[350px] bg-red-100/40 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 right-10 w-[500px] h-[300px] bg-red-100/30 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Header Galeri -->
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-[0.18em] uppercase mb-3 border border-red-200/80 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    GALERI KLIEN
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-neutral-900 tracking-tight">
                    Dokumentasi Hasil Produksi <span class="text-brand-red">Kaos Custom ZIPZAP</span>
                </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                <p class="mt-3.5 text-sm sm:text-base text-gray-600 leading-relaxed max-w-2xl mx-auto">
                    Lihat berbagai hasil produksi kaos custom ZIPZAP untuk kebutuhan perusahaan, komunitas, dan berbagai kegiatan event.
                </p>
            </div>

        </div>

        <!-- Infinite Seamless Marquee Slider Foto Klien (Bergeser ke Kiri, Berhenti Saat Hover) -->
        <div class="relative w-full overflow-hidden z-10 py-3">
            <!-- Gradient Edge Fade Kiri & Kanan -->
            <div class="pointer-events-none absolute inset-y-0 left-0 w-12 sm:w-28 lg:w-40 bg-gradient-to-r from-white via-white/80 to-transparent z-20"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-12 sm:w-28 lg:w-40 bg-gradient-to-l from-white via-white/80 to-transparent z-20"></div>

            <div class="animate-gallery-marquee items-stretch">
                @for($loopSet = 0; $loopSet < 2; $loopSet++)
                    <div class="flex items-stretch gap-5 sm:gap-6 shrink-0 pr-5 sm:pr-6" @if($loopSet === 1) aria-hidden="true" @endif>
                        @foreach($clientGalleries as $index => $gallery)
                            <button type="button"
                                    onclick="openGalleryLightbox({{ $index }})"
                                    @if($loopSet === 1) tabindex="-1" @endif
                                    class="gallery-marquee-card group w-[290px] sm:w-[360px] lg:w-[410px] shrink-0 text-left rounded-3xl p-3 bg-white border border-gray-200/90 shadow-card hover:border-brand-red hover:shadow-2xl hover:-translate-y-1.5 transition-all relative cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-red flex flex-col">
                                
                                <!-- Frame Foto Landscape 16:10 Utuh Tanpa Terpotong -->
                                <div class="relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-gray-100 border border-gray-100">
                                    <img src="{{ $gallery['image'] }}"
                                         alt="{{ $gallery['title'] }} - {{ $gallery['subtitle'] }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700"
                                         loading="lazy"
                                         decoding="async" fetchpriority="low">

                                    <!-- Badge Kategori di Kiri Atas -->
                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md border border-gray-200/80 text-[10px] sm:text-[11px] font-bold text-gray-800 tracking-wide shadow-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                        {{ $gallery['category'] }}
                                    </span>

                                    <!-- Ikon Zoom Hint di Kanan Atas -->
                                    <span class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/95 backdrop-blur-md border border-gray-200/80 text-gray-700 group-hover:bg-brand-red group-hover:border-brand-red group-hover:text-white flex items-center justify-center shadow-xs transition-all">
                                        <i class="fa-solid fa-expand text-xs"></i>
                                    </span>
                                </div>

                                <!-- Info Klien di Bawah Foto agar Wajah Tim Tidak Tertutup -->
                                <div class="px-2 pt-3.5 pb-1 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-extrabold text-neutral-900 leading-snug truncate group-hover:text-brand-red transition-colors">
                                            {{ $gallery['title'] }}
                                        </h3>
                                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5 truncate">
                                            {{ $gallery['subtitle'] }}
                                        </p>
                                    </div>
                                    <span class="w-8 h-8 rounded-xl bg-gray-50 border border-gray-200/80 text-gray-400 group-hover:bg-brand-red group-hover:border-brand-red group-hover:text-white flex items-center justify-center shrink-0 transition-all shadow-xs">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        <!-- Hint Interaksi di Bawah Slider -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 mt-6 flex justify-center">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white border border-gray-200/80 text-[11px] sm:text-xs font-semibold text-gray-500 shadow-xs">
                <i class="fa-solid fa-hand-pointer text-brand-red text-xs"></i>
                <span>Arahkan kursor ke foto untuk berhenti &bull; Klik foto untuk tampilan penuh</span>
            </div>
        </div>

        <!-- Modal Lightbox Preview Foto Galeri -->
        <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-label="Preview Galeri Klien">
            <div class="relative max-w-4xl w-full bg-neutral-900 rounded-3xl overflow-hidden border border-white/15 shadow-2xl">
                <button type="button" onclick="closeGalleryLightbox()" aria-label="Tutup Preview" class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-black/70 hover:bg-brand-red text-white border border-white/20 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>

                <button type="button" onclick="navigateGalleryLightbox(-1)" aria-label="Foto Sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/65 hover:bg-brand-red text-white border border-white/20 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <button type="button" onclick="navigateGalleryLightbox(1)" aria-label="Foto Berikutnya" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/65 hover:bg-brand-red text-white border border-white/20 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>

                <div class="bg-black flex items-center justify-center max-h-[75vh] overflow-hidden">
                    <img loading="lazy" id="lightbox-img" src="" alt="" class="w-full max-h-[75vh] object-contain">
                </div>

                <div class="p-4 sm:p-5 bg-neutral-950 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span id="lightbox-category" class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-red-400"></span>
                        <h3 id="lightbox-title" class="text-base sm:text-lg font-extrabold text-white"></h3>
                        <p id="lightbox-subtitle" class="text-xs sm:text-sm text-gray-400"></p>
                    </div>
                    <span id="lightbox-counter" class="text-xs font-bold text-gray-400 shrink-0"></span>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const galleryItems = @json($clientGalleries);
                const modal = document.getElementById('gallery-lightbox');
                const imgEl = document.getElementById('lightbox-img');
                const catEl = document.getElementById('lightbox-category');
                const titleEl = document.getElementById('lightbox-title');
                const subEl = document.getElementById('lightbox-subtitle');
                const counterEl = document.getElementById('lightbox-counter');
                let currentIdx = 0;

                function renderLightbox(idx) {
                    const item = galleryItems[idx];
                    if (!item) return;
                    currentIdx = idx;
                    imgEl.src = item.image;
                    imgEl.alt = item.title + ' - ' + item.subtitle;
                    catEl.textContent = item.category;
                    titleEl.textContent = item.title;
                    subEl.textContent = item.subtitle;
                    counterEl.textContent = `${idx + 1} / ${galleryItems.length}`;
                }

                window.openGalleryLightbox = function (idx) {
                    renderLightbox(idx);
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                };

                window.closeGalleryLightbox = function () {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.style.overflow = '';
                };

                window.navigateGalleryLightbox = function (dir) {
                    const nextIdx = (currentIdx + dir + galleryItems.length) % galleryItems.length;
                    renderLightbox(nextIdx);
                };

                if (modal) {
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) window.closeGalleryLightbox();
                    });
                }

                document.addEventListener('keydown', (e) => {
                    if (!modal || modal.classList.contains('hidden')) return;
                    if (e.key === 'Escape') window.closeGalleryLightbox();
                    if (e.key === 'ArrowLeft') window.navigateGalleryLightbox(-1);
                    if (e.key === 'ArrowRight') window.navigateGalleryLightbox(1);
                });
            })();
        </script>
    </section>
