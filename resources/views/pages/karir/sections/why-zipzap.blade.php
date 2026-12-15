<section class="bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div>
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-[0.16em] uppercase mb-3.5 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                    BUDAYA &amp; LINGKUNGAN KERJA ZIPZAP
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight text-[#0a0a0a]">
                    Berkembang Bersama,<br><span class="text-[#b91c1c]">Bertumbuh Setiap Hari</span>
                </h2>
                <div class="h-1.5 w-24 bg-gradient-to-r from-brand-red via-brand-red/60 to-transparent rounded-full mt-4"></div>
                <p class="mt-4 max-w-md text-sm sm:text-base leading-relaxed text-gray-600">
                    Bangun perjalanan karirmu bersama ZIPZAP melalui pengalaman kerja, pembelajaran berkelanjutan, dan lingkungan kolaboratif yang mendorong setiap individu untuk berkembang.
                </p>

                <ul class="mt-7 space-y-3.5">
                    @foreach (['Grow Yourself Everyday', 'Grow Career Forward', 'Grow Family Stronger', 'Grow Impact Meaningful'] as $reason)
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#b91c1c] text-white">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </span>
                            <span class="text-sm sm:text-base font-bold text-[#0a0a0a]">{{ $reason }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="grid h-[320px] sm:h-[440px] grid-cols-3 grid-rows-3 gap-2 sm:gap-3">
                <img src="{{ asset('assets/images/site-assets/career_culture.webp') }}" alt="Budaya Zipzap"
                    class="col-span-2 row-span-1 h-full w-full rounded-2xl object-cover shadow-md">
                <img src="{{ asset('assets/images/site-assets/growth-impact.webp') }}" alt="Budaya Zipzap"
                    class="col-span-1 row-span-2 h-full w-full rounded-2xl object-cover shadow-md">
                <img src="{{ asset('assets/images/site-assets/growth-career.webp') }}" alt="Budaya Zipzap"
                    class="col-span-1 row-span-2 h-full w-full rounded-2xl object-cover shadow-md">
                <img src="{{ asset('assets/images/site-assets/about-hero-team.webp') }}" alt="Tim Zipzap"
                    class="col-span-1 row-span-1 h-full w-full rounded-2xl object-cover shadow-md">
                <img src="{{ asset('assets/images/site-assets/growth-family.webp') }}" alt="Budaya Zipzap"
                    class="col-span-2 row-span-1 h-full w-full rounded-2xl object-cover shadow-md">
            </div>
        </div>
    </div>
</section>
