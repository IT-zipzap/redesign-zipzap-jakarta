    <section class="bg-white pb-14 lg:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-gray-200 bg-white shadow-card">
                <div class="grid lg:grid-cols-[0.95fr_1.05fr]">
                    <div class="relative min-h-[320px] overflow-hidden bg-brand-dark">
                        <img width="1448" height="1086" src="{{ asset('assets/images/cara-pemesanan/ketentuan-pemesanan-konveksi-zipzap.webp') }}"
                            alt="Tumpukan polo shirt ZIPZAP merah, putih, dan hitam"
                            class="absolute inset-0 h-full w-full object-cover opacity-80"
                            loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-red/95 via-brand-red/80 to-[#5C0609]/95"></div>
                        <div class="relative flex h-full flex-col justify-between p-6 sm:p-8 lg:p-10">
                            <div>
                                <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-white">
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    KETENTUAN PEMESANAN
                                </span>
                                <h2 class="text-3xl sm:text-4xl font-extrabold mt-4 tracking-tight text-white">Ringkasan Ketentuan</h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                                <p class="mt-3 max-w-md text-sm leading-relaxed text-red-50">
                                    Ketentuan ini bertujuan untuk memastikan proses pemesanan di ZIPZAP Garment berjalan lancar, aman, dan sesuai kesepakatan.
                                </p>
                            </div>
                            <a href="{{ route('legal.terms') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-white transition-colors hover:text-red-100">
                                Baca Syarat &amp; Ketentuan
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="p-5 sm:p-8 lg:p-10">
                        <div class="grid gap-3.5 sm:grid-cols-2">
                            @foreach($terms as $term)
                                <div class="flex items-start gap-3 rounded-2xl border border-gray-200 bg-white p-4">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                                        <i class="fa-solid {{ $term['icon'] }}"></i>
                                    </span>
                                    <p class="text-xs leading-relaxed text-gray-600 sm:text-sm">{{ $term['text'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
