    <!-- ========================================================
         SECTION 3: MATERIAL BAHAN KAOS (MERAH LOGO & MAROON BLEND)
         Sesuai visual referensi: 3 Kartu (PE SOFT, COTTON COMBED, COTTON BAMBOO)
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
                    <span class="inline-block px-4 py-1 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-extrabold tracking-wider uppercase mb-4 shadow-sm">
                        MATERIAL
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-[1.15] tracking-tight mb-4">
                        Material<br>
                        <span class="text-brand-red italic">Bahan Kaos</span>
                    </h2>
                    <p class="text-sm sm:text-base text-gray-300 leading-relaxed font-normal max-w-sm text-justify hyphens-auto">
                        Kami menyediakan berbagai pilihan bahan kaos sesuai kebutuhan dan budget Anda, tanpa mengorbankan kenyamanan.
                    </p>
                </div>

                <!-- Kolom Kanan: 3 Kartu Bahan (Putih Campur Merah Sesuai Polo Material) -->
                @php
                    $kaosMaterials = [
                        [
                            'title' => 'PE SOFT',
                            'image' => 'storage/site-assets/kain-pe-soft.webp',
                            'alt' => 'Tekstur Bahan PE Soft',
                            'features' => ['Cepat kering', 'Tidak mudah kusut', 'Warna lebih awet'],
                            'badge' => 'Cepat Kering',
                        ],
                        [
                            'title' => 'COTTON COMBED',
                            'image' => 'storage/site-assets/kain-cotton-combed.webp',
                            'alt' => 'Tekstur Bahan Cotton Combed',
                            'features' => ['Bahan 100% katun', 'Bahan nyaman dipakai', 'Menyerap keringat'],
                            'badge' => '100% Katun',
                        ],
                        [
                            'title' => 'COTTON BAMBOO',
                            'image' => 'storage/site-assets/kain-cotton-bamboo.webp',
                            'alt' => 'Tekstur Bahan Cotton Bamboo',
                            'features' => ['Super lembut', 'Antibakteri alami', 'Bahan adem'],
                            'badge' => 'Super Lembut',
                        ],
                    ];
                @endphp
                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
                    @foreach($kaosMaterials as $material)
                        <div class="relative overflow-hidden bg-gradient-to-b from-white via-white to-red-50/70 rounded-3xl p-5 sm:p-6 pt-6 border border-red-200/80 shadow-xl flex flex-col justify-between hover:-translate-y-1.5 hover:border-brand-red hover:shadow-red-glow transition-all duration-300 group">
                            <!-- Aksen Strip Merah Atas -->
                            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

                            <div>
                                <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden mb-5 bg-red-50/60 border border-red-100 shadow-inner">
                                    <img src="{{ asset($material['image']) }}"
                                         alt="{{ $material['alt'] }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                </div>
                                <h3 class="text-base sm:text-lg font-extrabold text-gray-900 group-hover:text-brand-red transition-colors tracking-tight mb-3.5">
                                    {{ $material['title'] }}
                                </h3>
                                <ul class="space-y-2.5 text-xs sm:text-sm text-gray-700 font-medium mb-5">
                                    @foreach($material['features'] as $feature)
                                        <li class="flex items-center gap-2.5">
                                            <i class="fa-solid fa-check text-brand-red text-sm shrink-0"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <span class="inline-flex items-center gap-1.5 w-fit px-3 py-1 rounded-full bg-brand-red text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                {{ $material['badge'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>
