<section class="bg-white py-12 sm:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div class="lg:order-2">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-[0.16em] uppercase mb-3.5 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                    BUDAYA &amp; LINGKUNGAN KERJA ZIPZAP
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight text-[#0a0a0a]">
                    Berkembang Bersama,<br><span class="text-[#b91c1c]">Bertumbuh Setiap Hari</span>
                </h2>
                <div class="h-1.5 w-24 bg-gradient-to-r from-brand-red via-brand-red/60 to-transparent rounded-full mt-4"></div>
                <p class="mt-4 text-base sm:text-lg leading-relaxed text-gray-600">
                    Bangun perjalanan karirmu bersama ZIPZAP melalui pengalaman kerja, pembelajaran berkelanjutan, dan lingkungan kolaboratif yang mendorong setiap individu untuk berkembang.
                </p>

                @php
                    $karirValues = [
                        ['title' => 'Grow Yourself Everyday', 'desc' => 'Terus belajar dan meningkatkan kompetensi.'],
                        ['title' => 'Grow Career Forward', 'desc' => 'Kembangkan potensi dan perjalanan karirmu.'],
                        ['title' => 'Grow Family Stronger', 'desc' => 'Bangun lingkungan kerja yang solid dan saling mendukung.'],
                        ['title' => 'Grow Impact Meaningful', 'desc' => 'Berikan kontribusi nyata melalui setiap pekerjaan.'],
                    ];
                @endphp

                <ul class="mt-7 space-y-4">
                    @foreach ($karirValues as $reason)
                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#b91c1c] text-white">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </span>
                            <div>
                                <p class="text-sm sm:text-base font-bold text-[#0a0a0a]">{{ $reason['title'] }}</p>
                                <p class="text-xs sm:text-sm text-gray-600 mt-0.5">{{ $reason['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:order-1">
                <img width="1254" height="1254" loading="lazy" src="{{ asset('assets/images/karir/budaya-kerja-tim-zipzap.webp') }}" alt="Budaya dan Kegiatan Tim ZIPZAP Garment"
                    class="w-full h-auto object-contain">
            </div>
        </div>
    </div>
</section>
