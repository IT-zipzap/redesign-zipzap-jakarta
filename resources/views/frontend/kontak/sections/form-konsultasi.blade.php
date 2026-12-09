<section class="pb-14 lg:pb-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl p-6 sm:p-10 lg:p-12 shadow-xl" style="background: linear-gradient(135deg, #c8102e 0%, #b91c1c 55%, #991b1b 100%);">
            <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:gap-12 items-center">

                {{-- Left Column: Copy & Value Props --}}
                <div class="text-white">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/20 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-white">
                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        KONSULTASI CEPAT
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-extrabold mt-4 leading-tight tracking-tight">
                        Konsultasi Produksi<br>Sekarang Juga!
                    </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>

                    <p class="mt-3 text-sm sm:text-base text-red-100 leading-relaxed max-w-md">
                        Sampaikan kebutuhan Anda, tim ZIPZAP siap memberikan rekomendasi dan penawaran terbaik.
                    </p>

                    <div class="mt-7 space-y-3">
                        @foreach([
                            ['icon' => 'fa-solid fa-bolt', 'title' => 'Respon Cepat', 'desc' => 'Tim kami siap membalas dengan cepat.'],
                            ['icon' => 'fa-solid fa-shield-check', 'title' => 'Solusi Tepat', 'desc' => 'Rekomendasi sesuai kebutuhan Anda.'],
                            ['icon' => 'fa-solid fa-users-gear', 'title' => 'Dukungan Profesional', 'desc' => 'Didampingi tim berpengalaman.'],
                        ] as $item)
                            <div class="flex items-center gap-4 rounded-2xl border border-white/15 px-4 py-3.5" style="background-color: rgba(0, 0, 0, 0.16);">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
                                    <i class="{{ $item['icon'] }}"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-white">{{ $item['title'] }}</p>
                                    <p class="text-xs text-red-100">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right Column: Form Card --}}
                <div class="rounded-2xl bg-white p-6 sm:p-8 shadow-2xl"
                     x-data="{
                         nama: '',
                         whatsapp: '',
                         email: '',
                         kebutuhan: '',
                         pesan: '',
                         submitForm() {
                             const lines = [
                                 'Halo Tim ZIPZAP, saya ingin konsultasi produksi:',
                                 'Nama: ' + this.nama,
                                 'WhatsApp: ' + this.whatsapp,
                                 this.email ? ('Email: ' + this.email) : null,
                                 'Jenis Kebutuhan: ' + this.kebutuhan,
                                 this.pesan ? ('Detail: ' + this.pesan) : null,
                             ].filter(Boolean).join('\n');
                             const url = 'https://wa.me/{{ $waNumber ?? "6281911377827" }}?text=' + encodeURIComponent(lines);
                             window.open(url, '_blank', 'noopener,noreferrer');
                         }
                     }">
                    <h3 class="text-xl font-extrabold text-gray-900">Kirim Pesan Ke Tim Kami</h3>
                    <p class="mt-1 text-xs text-gray-500">Isi formulir berikut dan kami akan segera menghubungi Anda.</p>

                    <form @submit.prevent="submitForm()" class="mt-5 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-bold text-gray-800 mb-1.5">
                                    Nama Lengkap <span class="text-brand-red">*</span>
                                </label>
                                <input type="text" x-model="nama" required placeholder="Masukkan nama Anda"
                                    class="w-full rounded-xl border border-gray-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-red focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-800 mb-1.5">
                                    Nomor WhatsApp <span class="text-brand-red">*</span>
                                </label>
                                <input type="tel" x-model="whatsapp" required placeholder="Contoh: 0819-1137-7827"
                                    class="w-full rounded-xl border border-gray-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-red focus:bg-white focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-bold text-gray-800 mb-1.5">Email</label>
                                <input type="email" x-model="email" placeholder="nama@domain.com"
                                    class="w-full rounded-xl border border-gray-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-red focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-800 mb-1.5">
                                    Jenis Kebutuhan <span class="text-brand-red">*</span>
                                </label>
                                <select x-model="kebutuhan" required
                                    class="w-full rounded-xl border border-gray-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:bg-white focus:outline-none">
                                    <option value="" disabled selected>Pilih kebutuhan</option>
                                    <option value="Kaos Custom">Kaos Custom</option>
                                    <option value="Polo Shirt">Polo Shirt</option>
                                    <option value="Kemeja / PDH / PDL">Kemeja / PDH / PDL</option>
                                    <option value="Jaket / Hoodie">Jaket / Hoodie</option>
                                    <option value="Seragam Perusahaan">Seragam Perusahaan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1.5">Pesan / Detail Kebutuhan</label>
                            <textarea x-model="pesan" rows="3" placeholder="Ceritakan kebutuhan Anda (jenis produk, jumlah, deadline, dll)"
                                class="w-full rounded-xl border border-gray-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-red focus:bg-white focus:outline-none"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-brand-red px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-red-glow transition-colors hover:bg-brand-darkRed cursor-pointer">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>KIRIM PESAN</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
