    <!-- ========================================================
         SECTION 3: MATERIAL TERBAIK (MERAH LOGO & MAROON BLEND)
         Sesuai visual referensi: Spesialisasi Material + 4 Kartu Kain Pique/Lacoste
         ======================================================== -->
    <section class="py-12 lg:py-16 relative overflow-hidden text-white bg-[#3B0508] border-t border-[#8F0D11]/40">
        <!-- Background Gradien Merah Logo (#EB1B21) di-mix Merah Maroon Mewah -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] pointer-events-none"></div>
        <div class="absolute -top-32 right-1/4 w-[500px] h-[500px] bg-brand-red/35 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 left-10 w-[500px] h-[500px] bg-[#5C0609]/70 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[420px] h-[300px] bg-brand-red/25 blur-[100px] rounded-full pointer-events-none"></div>
        <div class="absolute inset-0 bg-dot-pattern opacity-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Headline & Penjelasan Sesuai Gambar Referensi -->
                <div class="lg:col-span-4 text-left">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-extrabold tracking-wider uppercase mb-4 shadow-sm">
                        Spesialisasi
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-[1.15] tracking-tight mb-4">
                        Pilihan Bahan Kaos Polo<br>
                        <span class="text-brand-red italic">Custom Berkualitas</span>
                    </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                    <p class="text-sm sm:text-base text-gray-300 leading-relaxed font-normal max-w-sm text-justify hyphens-auto">
                        Pilih material terbaik untuk menghasilkan kaos polo custom yang nyaman digunakan, memiliki tampilan profesional, dan sesuai kebutuhan aktivitas Anda.
                    </p>
                </div>

                <!-- Kolom Kanan: 4 Kartu Kain Pique & Lacoste (Putih Campur Merah) -->
                @php
                    $poloMaterials = [
                        [
                            'title' => 'Lacoste CVC',
                            'image' => 'storage/site-assets/kain-pe-soft.webp',
                            'alt' => 'Lacoste CVC',
                            'img_class' => 'filter contrast-105',
                            'desc' => 'Tekstur heksagonal lembut &amp; sejuk.',
                            'badge' => 'Adem',
                        ],
                        [
                            'title' => 'Lacoste Cotton',
                            'image' => 'storage/site-assets/kain-cotton-combed.webp',
                            'alt' => 'Lacoste Cotton',
                            'img_class' => 'filter contrast-115',
                            'desc' => '100% serat katun serap keringat.',
                            'badge' => 'Tidak Menyusut',
                        ],
                        [
                            'title' => 'Lacoste Pique',
                            'image' => 'storage/site-assets/bahan lacoste pique.webp',
                            'alt' => 'Lacoste Pique',
                            'img_class' => '',
                            'desc' => 'Pori kokoh khas polo korporat.',
                            'badge' => 'Alami',
                        ],
                        [
                            'title' => 'Polyester',
                            'image' => 'storage/site-assets/kain-cotton-bamboo.webp',
                            'alt' => 'Polyester Dryfit',
                            'img_class' => 'filter brightness-105',
                            'desc' => 'Cepat kering &amp; tahan cuci awet.',
                            'badge' => 'Praktis',
                        ],
                    ];
                @endphp
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5">
                    @foreach($poloMaterials as $material)
                        <div class="relative overflow-hidden bg-gradient-to-b from-white via-white to-red-50/70 rounded-2xl p-4 pt-5 border border-red-200/80 shadow-xl flex flex-col justify-between hover:-translate-y-1.5 hover:border-brand-red hover:shadow-red-glow transition-all duration-300 group">
                            <!-- Aksen Strip Merah Atas -->
                            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

                            <div>
                                <div class="w-full aspect-square rounded-xl overflow-hidden mb-3.5 bg-red-50/60 border border-red-100 shadow-inner">
                                    <img src="{{ asset($material['image']) }}"
                                         alt="{{ $material['alt'] }}"
                                         class="w-full h-full object-cover {{ $material['img_class'] }} group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                </div>
                                <h4 class="text-sm font-extrabold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                                    {{ $material['title'] }}
                                </h4>
                                <p class="text-[11px] text-gray-600 leading-snug mb-3 text-justify hyphens-auto">
                                    {!! $material['desc'] !!}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 w-fit px-2.5 py-0.5 rounded-full bg-brand-red text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                {{ $material['badge'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>
