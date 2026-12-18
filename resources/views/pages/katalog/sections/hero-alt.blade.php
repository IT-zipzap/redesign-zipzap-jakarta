<section id="katalog-hero-alt" class="relative w-full overflow-hidden bg-white pt-28 pb-16 sm:pt-32 sm:pb-24">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">

            <!-- Left Column: Copy & CTA -->
            <div class="lg:col-span-6 text-left">
                <div class="inline-flex items-center gap-3 mb-4">
                    <span class="h-0.5 w-8 bg-gray-300"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">
                        Layanan Konveksi &amp; Garment Profesional
                    </span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] leading-[1.12] tracking-tight">
                    Mitra Garmen Terbaik yang <span class="text-brand-red">Dapat Anda Percaya.</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm sm:text-base text-gray-600 leading-relaxed">
                    ZIPZAP menghadirkan kualitas produksi terbaik untuk setiap kebutuhan pakaian, seragam, dan merchandise Anda. Dengan tenaga ahli berpengalaman, teknologi modern, dan standar kualitas yang ketat, kami siap mewujudkan hasil presisi yang sesuai dengan keinginan Anda.
                </p>

                <div class="mt-8">
                    <a href="#katalog-produk"
                       class="inline-flex items-center gap-3 rounded-xl bg-[#111827] px-6 py-3.5 text-sm font-bold text-white shadow-md transition-all hover:bg-brand-red hover:-translate-y-0.5">
                        <span>Lihat Katalog Produk</span>
                        <i class="fa-solid fa-plus text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Right Column: Clean 2-Column Image Collage + 18+ Badge -->
            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-lg grid grid-cols-2 gap-4 items-center">
                    <!-- Left Tall Image -->
                    <div class="relative h-80 sm:h-96 rounded-3xl overflow-hidden shadow-xl border-4 border-white">
                        <img width="1200" height="896" loading="eager" fetchpriority="high" src="{{ asset('assets/images/katalog/about-hero-workshop.webp') }}"
                             alt="Workshop Jahit Zipzap Garment"
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Right Stacked 2 Images -->
                    <div class="flex flex-col gap-4">
                        <div class="h-36 sm:h-44 rounded-2xl overflow-hidden shadow-lg border-4 border-white">
                            <img loading="eager" fetchpriority="high" src="{{ asset('assets/images/katalog/folded-polo-stack.webp') }}"
                                 alt="Produk Polo & Seragam Zipzap"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="h-44 sm:h-52 rounded-3xl overflow-hidden shadow-lg border-4 border-white">
                            <img loading="eager" fetchpriority="high" src="{{ asset('assets/images/katalog/about-hero-team.webp') }}"
                                 alt="Tim Produksi Zipzap"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Floating 18+ Years Experience Card -->
                    <div class="absolute left-1/2 -translate-x-1/2 bottom-4 z-20 bg-white rounded-2xl px-6 py-4 shadow-2xl border border-gray-100 text-center">
                        <p class="text-3xl font-black text-brand-red leading-none">18+</p>
                        <p class="mt-1 text-xs font-semibold text-gray-700 leading-tight">
                            Tahun Pengalaman
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
