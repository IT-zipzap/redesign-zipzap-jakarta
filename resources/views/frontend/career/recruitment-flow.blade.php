@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waText = 'Halo Zip Zap Konveksi, saya ingin bertanya mengenai proses rekrutmen di ZIPZAP.';
@endphp

<section id="alur-rekrutmen" class="bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#b91c1c]">ALUR REKRUTMEN</p>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight text-[#0a0a0a]">
                Proses Rekrutmen yang <span class="text-[#b91c1c]">Jelas &amp; Transparan</span>
            </h2>
            <div class="mx-auto mt-4 h-1 w-20 rounded-full bg-[#b91c1c]"></div>
            <p class="mx-auto mt-4 max-w-2xl text-sm sm:text-base leading-relaxed text-gray-600">
                Kami menjaga proses seleksi tetap terstruktur agar Anda dapat mempersiapkan diri di setiap tahap.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['num' => '01', 'icon' => 'fa-file-arrow-up', 'title' => 'Kirim Lamaran', 'desc' => 'Lengkapi data dan unggah CV serta portofolio melalui halaman rekrutmen resmi ZIPZAP.'],
                ['num' => '02', 'icon' => 'fa-magnifying-glass', 'title' => 'Screening', 'desc' => 'Tim HR meninjau kesesuaian pengalaman, keahlian, dan kebutuhan posisi.'],
                ['num' => '03', 'icon' => 'fa-comments', 'title' => 'Wawancara', 'desc' => 'Wawancara dapat dilakukan secara online atau offline sesuai jadwal yang disepakati.'],
                ['num' => '04', 'icon' => 'fa-circle-check', 'title' => 'Hasil & Offering', 'desc' => 'Kandidat yang lolos akan dihubungi mengenai hasil seleksi dan langkah berikutnya.'],
            ] as $step)
                <div class="relative rounded-2xl border border-gray-200 bg-white p-5 shadow-xs hover:border-red-200 hover:shadow-md transition-all">
                    <span class="pointer-events-none absolute right-4 top-4 text-4xl font-black leading-none text-gray-100 select-none">{{ $step['num'] }}</span>
                    <div class="relative flex h-11 w-11 items-center justify-center rounded-xl bg-[#b91c1c] text-white shadow-sm">
                        <i class="fa-solid {{ $step['icon'] }}"></i>
                    </div>
                    <h3 class="relative mt-4 text-base font-extrabold text-[#0a0a0a]">{{ $step['title'] }}</h3>
                    <p class="relative mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-red-100 bg-red-50/60 px-5 py-5">
            <div>
                <p class="text-sm font-extrabold text-[#0a0a0a]">Proses seleksi umumnya memakan waktu 7&ndash;14 hari kerja.</p>
                <p class="mt-1 text-xs text-gray-600">Untuk pertanyaan seputar rekrutmen, hubungi tim kami.</p>
            </div>
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waText) }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#b91c1c] px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-[#0a0a0a] transition-colors">
                <i class="fa-brands fa-whatsapp text-base"></i>
                Tanya Rekrutmen
            </a>
        </div>
    </div>
</section>
