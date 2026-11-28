    <!-- ========================================================
         SECTION 5: GALERI HASIL PRODUKSI (HITAM CAMPUR MERAH)
         ======================================================== -->
    @php
        $clientGalleries = [
            [
                'image' => asset('storage/galleries/akunls7kpz80O2YnGVGtF0ZDLsDAlg8GxX29FxJT.jpg'),
                'title' => 'Hijrah Food Group',
                'subtitle' => 'Employee Gathering — Talaga Cikeas, Bogor',
                'category' => 'Employee Gathering',
            ],
            [
                'image' => asset('storage/galleries/eUQkngigrS9qtDg0ux4oxMEg3CajOmyhcMieaXlJ.jpg'),
                'title' => 'Zeodda Indonesia',
                'subtitle' => 'Corporate Gathering 2025 — Carita Anyer',
                'category' => 'Corporate Gathering',
            ],
            [
                'image' => asset('storage/galleries/sjnIXqBwQEer2w91aC3fCIlENfkWEYknvkoqGjqB.jpg'),
                'title' => 'Biro Perekonomian & SDA Setda DIY',
                'subtitle' => '13th Anniversary — Kaos Kombinasi Custom',
                'category' => 'Anniversary Event',
            ],
            [
                'image' => asset('storage/galleries/8o9sV4gCzTRxAN4wCK2mBgRCIVMQ9kO4B9tarbkJ.jpg'),
                'title' => 'PT Wijaya Karya (Persero) Tbk',
                'subtitle' => 'Dirgahayu ke-64 — Seragam Tim Operasional',
                'category' => 'BUMN / Korporat',
            ],
            [
                'image' => asset('storage/galleries/5fRriBxusM6uZ770d8EHBTSkE8BWyGYNvYaHHZnh.jpg'),
                'title' => 'PT IAPMO Group Indonesia',
                'subtitle' => 'Seragam Kerja Tim Testing & Inspection',
                'category' => 'Corporate Team',
            ],
            [
                'image' => asset('storage/galleries/L2DpYOdUaowmHbBJ7eXeUAnEbV0h1BalzVXvz0l2.jpg'),
                'title' => 'Corporate Outing & Community',
                'subtitle' => 'Kaos Event Outdoor — Cotton Combed Premium',
                'category' => 'Outdoor Outing',
            ],
        ];
    @endphp
    <section id="galeri-klien" class="py-14 lg:py-20 relative overflow-hidden text-white"
             style="background: radial-gradient(circle at 50% 35%, rgba(235, 27, 33, 0.26) 0%, rgba(15, 15, 15, 0.97) 68%), #0a0a0a;">
        
        <!-- Ambient Red Glow Spheres (Latar Belakang Hitam Campur Merah Elegan) -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[650px] h-[650px] bg-red-600/20 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -bottom-32 right-10 w-[500px] h-[500px] bg-red-900/25 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-dot-pattern opacity-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Header Galeri -->
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-extrabold tracking-wider uppercase mb-3 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    GALERI KLIEN
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                    Dokumentasi <span class="text-brand-red">Hasil Produksi Kami</span>
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
                <p class="mt-4 text-sm sm:text-base text-gray-300 leading-relaxed">
                    Dipercaya oleh perusahaan BUMN, swasta nasional, instansi pemerintahan, hingga acara gathering berskala ratusan hingga ribuan peserta.
                </p>
            </div>

        </div>

        <!-- Infinite Seamless Marquee Slider Foto Klien (Bergeser ke Kiri, Berhenti Saat Hover) -->
        <div class="relative w-full overflow-hidden z-10 py-3">
            <!-- Gradient Edge Fade Kiri & Kanan -->
            <div class="pointer-events-none absolute inset-y-0 left-0 w-12 sm:w-28 lg:w-40 bg-gradient-to-r from-[#0a0a0a] via-[#0a0a0a]/75 to-transparent z-20"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-12 sm:w-28 lg:w-40 bg-gradient-to-l from-[#0a0a0a] via-[#0a0a0a]/75 to-transparent z-20"></div>

            <div class="animate-gallery-marquee items-stretch">
                @for($loopSet = 0; $loopSet < 2; $loopSet++)
                    <div class="flex items-stretch gap-5 sm:gap-6 shrink-0 pr-5 sm:pr-6" @if($loopSet === 1) aria-hidden="true" @endif>
                        @foreach($clientGalleries as $index => $gallery)
                            <button type="button"
                                    onclick="openGalleryLightbox({{ $index }})"
                                    @if($loopSet === 1) tabindex="-1" @endif
                                    class="gallery-marquee-card group w-[290px] sm:w-[360px] lg:w-[410px] shrink-0 text-left rounded-3xl p-2.5 bg-white/[0.04] backdrop-blur-md border border-white/10 shadow-2xl hover:border-brand-red hover:bg-white/[0.08] hover:shadow-[0_20px_50px_-12px_rgba(235,27,33,0.55)] hover:-translate-y-1.5 hover:scale-[1.02] relative cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-red flex flex-col">
                                
                                <!-- Frame Foto Landscape 16:10 Utuh Tanpa Terpotong -->
                                <div class="relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-neutral-950">
                                    <img src="{{ $gallery['image'] }}"
                                         alt="{{ $gallery['title'] }} - {{ $gallery['subtitle'] }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700"
                                         loading="lazy"
                                         decoding="async">

                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20"></div>

                                    <!-- Badge Kategori di Kiri Atas -->
                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/70 backdrop-blur-md border border-white/15 text-[10px] sm:text-[11px] font-bold text-white tracking-wide">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                        {{ $gallery['category'] }}
                                    </span>

                                    <!-- Ikon Zoom Hint di Kanan Atas -->
                                    <span class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white/85 group-hover:bg-brand-red group-hover:border-brand-red group-hover:text-white flex items-center justify-center transition-all">
                                        <i class="fa-solid fa-expand text-xs"></i>
                                    </span>
                                </div>

                                <!-- Info Klien di Bawah Foto agar Wajah Tim Tidak Tertutup -->
                                <div class="px-2.5 pt-3 pb-1.5 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-extrabold text-white leading-snug truncate group-hover:text-red-300 transition-colors">
                                            {{ $gallery['title'] }}
                                        </h3>
                                        <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5 truncate">
                                            {{ $gallery['subtitle'] }}
                                        </p>
                                    </div>
                                    <span class="w-8 h-8 rounded-xl bg-white/5 border border-white/10 text-gray-300 group-hover:bg-brand-red group-hover:border-brand-red group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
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
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-[11px] sm:text-xs font-medium text-gray-300">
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
                    <img id="lightbox-img" src="" alt="" class="w-full max-h-[75vh] object-contain">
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
