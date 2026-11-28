    {{--
         OPSI ALTERNATIF SECTION 1: HERO KATEGORI PRODUK KAOS (CENTERED WHITE + DUAL VISUAL + STATS)
         Cara pakai di kaos/index.blade.php: ganti 'frontend.product.kaos.partials.hero' menjadi
         'frontend.product.kaos.partials.hero-alt'
    --}}
    @php
        $kaosAltClients = (isset($clients) && count($clients) > 0) ? collect($clients) : collect([
            (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
            (object)['name' => 'Garuda Indonesia', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
            (object)['name' => 'BCA', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
            (object)['name' => 'BRI', 'logo' => 'clients/ZxPhhzjRDWJP60GCaWud1M4s25DGPVX2Dx8x3SX8.webp'],
            (object)['name' => 'Dompet Dhuafa', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
            (object)['name' => 'Wijaya Karya', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
            (object)['name' => 'Waskita', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
            (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
        ]);
    @endphp

    <section id="kaos-hero-alt" class="relative w-full overflow-hidden bg-white pt-24 pb-12 sm:pt-28 sm:pb-16 lg:min-h-[86vh] lg:flex lg:items-center">
        <div class="mx-auto w-full max-w-[1440px] px-4 sm:px-6 lg:px-10 xl:px-12">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-4">

                <!-- Sisi Kiri (Desktop): Model Kaos Merah + Lingkaran Merah + Floating Badge -->
                <div class="relative hidden lg:col-span-3 lg:flex items-end justify-center min-h-[420px]">
                    <div class="relative flex items-end justify-center w-full max-w-[300px] h-[400px]">
                        <!-- Lingkaran Merah di Belakang Model -->
                        <div class="absolute bottom-2 left-1/2 -translate-x-1/2 h-[260px] w-[260px] xl:h-[285px] xl:w-[285px] rounded-full bg-gradient-to-br from-[#f87171] via-[#ef4444]/85 to-[#b91c1c] shadow-lg"></div>

                        <!-- Floating Card Katalog Bahan + Centang Hijau -->
                        <div class="absolute top-6 right-1 xl:right-2 z-20 flex h-[74px] w-[74px] items-center justify-center rounded-2xl border border-gray-100 bg-white shadow-[0_14px_32px_rgba(17,24,39,0.12)]">
                            <svg class="h-9 w-9 text-[#b91c1c]" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 12L15.5 9L19 12L22.5 9L26 12L29.5 9L33 12V33L29.5 36L26 33L22.5 36L19 33L15.5 36L12 33V12Z" fill="#b91c1c" fill-opacity="0.14" stroke="#b91c1c" stroke-width="2.2" stroke-linejoin="round"/>
                                <path d="M17 17H28M17 22.5H28M17 28H24" stroke="#b91c1c" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                            <span class="absolute -top-2 -right-2 flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white shadow-md ring-2 ring-white">
                                <i class="fa-solid fa-check text-xs"></i>
                            </span>
                        </div>

                        <!-- Foto Cutout Model Kaos Merah -->
                        <div class="relative z-10 flex h-[385px] w-full items-end justify-center overflow-hidden rounded-b-full">
                            <img
                                src="{{ asset('storage/site-assets/hero-model-left.png') }}"
                                alt="Model Kaos Oblong Merah PT ZIPZAP GARMENT"
                                class="h-[375px] w-auto object-contain object-bottom drop-shadow-[0_14px_24px_rgba(0,0,0,0.18)]"
                                fetchpriority="high"
                                decoding="async"
                            />
                        </div>
                    </div>
                </div>

                <!-- Tengah: Kategori Produk, Headline, Deskripsi, 3 Kartu Statistik, & Marquee Logo Klien -->
                <div class="lg:col-span-6 text-center px-1 sm:px-4">
                    <span class="inline-block text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.22em] text-[#111827]/75 mb-3">
                        KATEGORI PRODUK
                    </span>

                    <h1 class="text-3xl sm:text-5xl xl:text-[3.35rem] font-extrabold text-[#0a0a0a] leading-[1.12] tracking-tight">
                        Wujudkan Kaos Oblong<br>
                        <span class="text-[#b91c1c]">Impian untuk Bisnis</span><br>
                        Anda
                    </h1>

                    <p class="mt-4 sm:mt-5 text-sm sm:text-base text-gray-600 leading-relaxed max-w-xl mx-auto">
                        Kami memproduksi kaos oblong, kaos custom, dan kaos sablon berkualitas tinggi untuk kebutuhan perusahaan, komunitas, dan brand Anda dengan standar terbaik.
                    </p>

                    <!-- 3 Kartu Statistik -->
                    <div id="kaos-alt-stats" class="mt-7 grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3 w-full max-w-2xl mx-auto text-left">
                        <!-- Stat 1: 9.521+ Perusahaan -->
                        <div class="bg-white/95 backdrop-blur-md rounded-xl px-3 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex items-center gap-2 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
                            <div class="w-8 h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-building text-xs text-brand-red"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                                    <span class="kaos-alt-counter" data-target="9521" data-suffix="+">9.521+</span>
                                </div>
                                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight whitespace-nowrap">Perusahaan</div>
                            </div>
                        </div>

                        <!-- Stat 2: 2.932.173+ Kaos Oblong -->
                        <div class="bg-white/95 backdrop-blur-md rounded-xl px-3 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex items-center gap-2 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
                            <div class="w-8 h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-shirt text-xs text-brand-red"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                                    <span class="kaos-alt-counter" data-target="2932173" data-suffix="+">2.932.173+</span>
                                </div>
                                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight whitespace-nowrap">Kaos Oblong</div>
                            </div>
                        </div>

                        <!-- Stat 3: 18+ Tahun Pengalaman -->
                        <div class="col-span-2 sm:col-span-1 bg-white/95 backdrop-blur-md rounded-xl px-3 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex items-center gap-2 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
                            <div class="w-8 h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-award text-xs text-brand-red"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                                    <span class="kaos-alt-counter" data-target="18" data-suffix="+">18+</span>
                                </div>
                                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight whitespace-nowrap">Tahun Pengalaman</div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Visual Kiri & Kanan Khusus Mobile / Tablet (< lg) -->
                    <div class="mt-7 grid grid-cols-2 gap-3 max-w-md mx-auto lg:hidden">
                        <div class="relative h-44 sm:h-52 rounded-2xl bg-gradient-to-br from-red-50 to-white border border-gray-200/80 overflow-hidden flex items-end justify-center pt-3 shadow-sm">
                            <div class="absolute bottom-2 h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-gradient-to-br from-[#f87171] via-[#ef4444]/85 to-[#b91c1c]"></div>
                            <img
                                src="{{ asset('storage/site-assets/hero-model-left.png') }}"
                                alt="Model Kaos Merah PT ZIPZAP GARMENT"
                                class="relative z-10 h-40 sm:h-48 w-auto object-contain object-bottom"
                                loading="lazy"
                            />
                            <span class="absolute top-2 left-2 z-20 rounded-full bg-white/95 border border-gray-200 px-2 py-0.5 text-[10px] font-bold text-[#111827] shadow-xs">
                                <i class="fa-solid fa-check text-emerald-500 mr-1"></i>Kaos Custom
                            </span>
                        </div>

                        <div class="relative h-44 sm:h-52 rounded-2xl bg-gradient-to-br from-neutral-900 via-[#1c0709] to-[#b91c1c] overflow-hidden flex items-center justify-center p-2.5 shadow-sm">
                            <img
                                src="{{ asset('storage/site-assets/folded-polo-stack.jpg') }}"
                                alt="Tumpukan Kaos Lipat Berkualitas PT ZIPZAP GARMENT"
                                class="h-full w-full rounded-xl object-cover shadow-lg"
                                loading="lazy"
                            />
                            <span class="absolute top-2 right-2 z-20 rounded-full bg-white/95 px-2 py-0.5 text-[10px] font-extrabold text-[#b91c1c] shadow-xs">
                                200+ Kustomisasi
                            </span>
                        </div>
                    </div>

                    <!-- Garis Putus-putus Pembatas + Marquee Logo Klien Grayscale -->
                    <div class="mt-7 pt-5 border-t border-dashed border-gray-300 w-full max-w-2xl mx-auto">
                        <div class="relative w-full overflow-hidden">
                            <div class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-14 bg-gradient-to-r from-white via-white/80 to-transparent z-10"></div>
                            <div class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-14 bg-gradient-to-l from-white via-white/80 to-transparent z-10"></div>

                            <div class="animate-marquee-left items-center py-1 select-none">
                                <div class="flex items-center gap-8 sm:gap-10 shrink-0 pr-8 sm:pr-10">
                                    @foreach($kaosAltClients as $client)
                                        @php
                                            $logoUrl = Str::startsWith($client->logo, ['http://', 'https://'])
                                                ? $client->logo
                                                : asset('storage/' . $client->logo);
                                        @endphp
                                        <img
                                            src="{{ $logoUrl }}"
                                            alt="{{ $client->name ?? 'Klien Zipzap Garment' }}"
                                            class="h-5 sm:h-6 w-auto max-w-[105px] object-contain shrink-0 grayscale opacity-75 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                                            loading="lazy"
                                        />
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-8 sm:gap-10 shrink-0 pr-8 sm:pr-10" aria-hidden="true">
                                    @foreach($kaosAltClients as $client)
                                        @php
                                            $logoUrl = Str::startsWith($client->logo, ['http://', 'https://'])
                                                ? $client->logo
                                                : asset('storage/' . $client->logo);
                                        @endphp
                                        <img
                                            src="{{ $logoUrl }}"
                                            alt="{{ $client->name ?? 'Klien Zipzap Garment' }}"
                                            class="h-5 sm:h-6 w-auto max-w-[105px] object-contain shrink-0 grayscale opacity-75 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                                            loading="lazy"
                                        />
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan (Desktop): Stack Lipatan Kaos + Card Miring Hitam-Merah + Floating Badges -->
                <div class="relative hidden lg:col-span-3 lg:flex items-center justify-center min-h-[420px]">
                    <div class="relative flex items-center justify-center w-full max-w-[310px] h-[380px]">
                        <!-- Card Miring Hitam-Merah di Belakang Stack -->
                        <div class="absolute inset-x-4 bottom-8 h-[245px] xl:h-[265px] -rotate-6 rounded-[28px] bg-gradient-to-br from-[#262626] via-[#1c0709] to-[#b91c1c] shadow-2xl"></div>

                        <!-- Floating Card Kiri Atas: Ikon Gulungan Kain Merah -->
                        <div class="absolute top-6 left-0 z-20 flex h-13 w-13 items-center justify-center rounded-2xl border border-gray-100 bg-white shadow-[0_12px_28px_rgba(17,24,39,0.12)]">
                            <i class="fa-solid fa-scroll text-lg text-[#b91c1c]"></i>
                        </div>

                        <!-- Floating Card Kanan Atas: 200+ Kustomisasi Bebas -->
                        <div class="absolute top-2 right-0 z-20 rounded-2xl border border-gray-100 bg-white px-3.5 py-2.5 shadow-[0_12px_28px_rgba(17,24,39,0.14)] text-left">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50 text-[#b91c1c] shrink-0">
                                    <i class="fa-solid fa-layer-group text-xs"></i>
                                </span>
                                <span class="text-sm font-extrabold text-[#0a0a0a]">200+</span>
                            </div>
                            <div class="mt-1 flex items-center gap-1 text-[10px] font-bold text-gray-600 whitespace-nowrap">
                                <i class="fa-solid fa-check text-[#111827] text-[9px]"></i>
                                <span>Kustomisasi Bebas</span>
                            </div>
                        </div>

                        <!-- Foto Tumpukan Kaos Lipat Merah-Putih-Hitam -->
                        <div class="relative z-10 w-[250px] xl:w-[270px] h-[220px] xl:h-[235px] rounded-[24px] overflow-hidden shadow-[0_22px_45px_rgba(0,0,0,0.32)] border border-white/15 rotate-2 translate-y-4">
                            <img
                                src="{{ asset('storage/site-assets/folded-polo-stack.jpg') }}"
                                alt="Tumpukan Kaos Lipat Merah Putih Hitam PT ZIPZAP GARMENT"
                                class="h-full w-full object-cover object-center"
                                fetchpriority="high"
                                decoding="async"
                            />
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('kaos-alt-stats');
        if (!container) return;
        const counters = container.querySelectorAll('.kaos-alt-counter');
        let animated = false;

        function runKaosAltCounters() {
          if (animated) return;
          animated = true;
          counters.forEach((el) => {
            const target = parseInt(el.dataset.target || '0', 10);
            const suffix = el.dataset.suffix || '';
            const duration = 1600;
            const start = performance.now();

            function tick(now) {
              const progress = Math.min((now - start) / duration, 1);
              const eased = 1 - Math.pow(1 - progress, 3);
              el.textContent = Math.floor(eased * target).toLocaleString('id-ID') + suffix;
              if (progress < 1) {
                requestAnimationFrame(tick);
              } else {
                el.textContent = target.toLocaleString('id-ID') + suffix;
              }
            }
            requestAnimationFrame(tick);
          });
        }

        if ('IntersectionObserver' in window) {
          const obs = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting)) {
              runKaosAltCounters();
              obs.disconnect();
            }
          }, { threshold: 0.25 });
          obs.observe(container);
        } else {
          runKaosAltCounters();
        }
      });
    </script>
