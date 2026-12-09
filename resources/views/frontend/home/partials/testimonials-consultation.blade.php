  <!-- ==================== 8. TESTIMONI KLIEN & CTA BANNER ==================== -->
  <section class="py-16 lg:py-20 bg-slate-50 border-t border-gray-200/70" style="background-color: #f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Testimoni Klien -->
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red bg-red-100/70 border border-red-200/60 px-4 py-1.5 rounded-full shadow-xs mb-3.5">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> KATA MEREKA TENTANG KAMI
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">
          Dipercaya Berbagai Perusahaan untuk <span class="text-brand-red">Kebutuhan Konveksi</span>
        </h2>
        <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
      </div>

      <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 md:mx-0 md:px-0 md:pb-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible mb-16 [&>*]:w-[85vw] [&>*]:max-w-[340px] [&>*]:shrink-0 [&>*]:snap-center md:[&>*]:w-auto md:[&>*]:max-w-none">
        @if(isset($testimonials) && $testimonials->isNotEmpty())
          @foreach($testimonials->take(3) as $item)
            @php
              $initials = collect(explode(' ', trim($item->name ?? 'ZP')))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
              $rating = (int) ($item->rating ?? 5);
            @endphp
            <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card flex flex-col justify-between">
              <div>
                <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
                  @for($i = 0; $i < $rating; $i++)
                    <i class="fa-solid fa-star"></i>
                  @endfor
                </div>
                <p class="text-sm text-gray-600 italic leading-relaxed text-justify hyphens-auto">
                  "{{ $item->content }}"
                </p>
              </div>
              <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm shrink-0">{{ $initials ?: 'ZP' }}</div>
                <div>
                  <h4 class="text-sm font-extrabold text-brand-dark">{{ $item->name }}</h4>
                  @if(!empty($item->role))
                    <p class="text-xs text-gray-500">{{ $item->role }}</p>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        @else
        <!-- Testimoni 1 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed text-justify hyphens-auto">
            "Sudah 4 tahun berturut-turut percayakan pengadaan 1.200 pcs kaos polo seragam kantor ke PT Zipzap Garment. Bahan adem, bordir sangat rapat, dan tidak pernah telat deadline."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">AR</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Andi Rahmadhani</h4>
              <p class="text-xs text-gray-500">Head of General Affairs â€” Perusahaan Logistik</p>
            </div>
          </div>
        </div>

        <!-- Testimoni 2 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed text-justify hyphens-auto">
            "Untuk acara family gathering nasional kami pesan 850 kaos cotton combed. Tim Zipzap sangat responsif bantu revisi mockup dan packing-nya sudah dipisah per divisi."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-dark text-white font-bold flex items-center justify-center text-sm">NS</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Nadia Salsabila</h4>
              <p class="text-xs text-gray-500">HR & Internal Event Committee</p>
            </div>
          </div>
        </div>

        <!-- Testimoni 3 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed text-justify hyphens-auto">
            "Kualitas jahitan kemeja PDH dan jaket operasional tim lapangan sangat kokoh. Administrasi penawaran dan faktur pajak juga lengkap untuk kebutuhan korporasi."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">BP</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Budi Prasetyo</h4>
              <p class="text-xs text-gray-500">Procurement Manager â€” Sektor Energi & Konstruksi</p>
            </div>
          </div>
        </div>
        @endif
      </div>

      <!-- CTA Banner & Form Konsultasi & Mockup Desain Gratis (Latar Merah Logo & Maroon Blend) -->
      <div id="konsultasi" class="relative rounded-3xl overflow-hidden section-brand-blend text-white p-5 sm:p-7 lg:p-8 shadow-2xl border border-white/15" style="background: linear-gradient(135deg, #c8102e 0%, #b91c1c 55%, #7f1d1d 100%);">
        <!-- Aksen Dekoratif Halus -->
        <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-brand-red/35 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-[#5C0609]/60 blur-3xl"></div>
        <div class="pointer-events-none absolute top-1/2 left-1/3 -translate-y-1/2 w-64 h-64 rounded-full bg-brand-red/25 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
          
          <!-- Kolom Kiri: Informasi & Keunggulan Konsultasi -->
          <div class="lg:col-span-5 text-center lg:text-left">
            <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 text-white text-[11px] font-extrabold uppercase tracking-wider px-3.5 py-1 rounded-full mb-3">
              <span class="w-1.5 h-1.5 rounded-full bg-red-300 animate-pulse"></span>
              Konsultasi &amp; Mockup Desain Gratis
            </span>
            <h2 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold leading-tight tracking-tight">
              {{ $settings['consultation_title'] ?? 'Wujudkan Kebutuhan Konveksi Perusahaan Anda Bersama ZIPZAP' }}
            </h2>
            <p class="mt-2.5 text-xs sm:text-sm text-red-100/95 leading-relaxed text-justify hyphens-auto">
              {{ $settings['consultation_desc'] ?? 'Konsultasikan kebutuhan seragam dan apparel perusahaan Anda bersama tim ZIPZAP. Dapatkan rekomendasi bahan, estimasi biaya, dan solusi produksi yang sesuai dengan kebutuhan bisnis Anda.' }}
            </p>

            <div class="hidden sm:block mt-4 space-y-2 text-left max-w-md mx-auto lg:mx-0">
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-solid fa-pen-ruler text-[11px]"></i>
                </span>
                <span><strong class="text-white">Gratis Mockup Desain</strong> sebelum masuk produksi</span>
              </div>
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-solid fa-swatchbook text-[11px]"></i>
                </span>
                <span><strong class="text-white">Penawaran Resmi &amp; Sampel Bahan</strong> korporat</span>
              </div>
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-brands fa-whatsapp text-xs"></i>
                </span>
                <span><strong class="text-white">Respon Cepat Konsultan</strong> langsung via WhatsApp</span>
              </div>
            </div>
          </div>

          <!-- Kolom Kanan: Form Pengisian Konsultasi & Mockup Desain Gratis -->
          <div class="lg:col-span-7">
            <div class="bg-white text-brand-dark rounded-2xl overflow-hidden shadow-2xl border border-white/30">
              <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-[#B81217] to-[#5C0609]"></div>
              <div class="p-4 sm:p-5 lg:p-6">
                <div class="flex items-start justify-between gap-3 mb-3.5">
                  <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark">Form Konsultasi &amp; Mockup Gratis</h3>
                    <p class="text-xs text-gray-500 mt-0.5 text-justify hyphens-auto">Isi data kebutuhan Anda untuk mendapatkan mockup dan estimasi terbaik.</p>
                  </div>
                  <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-brand-lightRed text-brand-red text-[10px] font-extrabold uppercase tracking-wider shrink-0">
                    <i class="fa-solid fa-bolt text-[9px]"></i> Fast Respon
                  </span>
                </div>

                <form id="consultation-form" class="space-y-2.5" novalidate>
                  @csrf
                  <div class="grid grid-cols-2 xl:grid-cols-3 gap-2.5">
                    <div>
                      <label for="consult-name" class="block text-[11px] font-bold text-gray-700 mb-1">Nama Lengkap / PIC <span class="text-brand-red">*</span></label>
                      <input type="text" id="consult-name" name="name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-whatsapp" class="block text-[11px] font-bold text-gray-700 mb-1">Nomor WhatsApp <span class="text-brand-red">*</span></label>
                      <input type="tel" id="consult-whatsapp" name="whatsapp" required inputmode="numeric" maxlength="15" placeholder="081234567890" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-institution" class="block text-[11px] font-bold text-gray-700 mb-1">Perusahaan / Instansi</label>
                      <input type="text" id="consult-institution" name="institution" placeholder="PT Maju Bersama" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-city" class="block text-[11px] font-bold text-gray-700 mb-1">Wilayah / Kota</label>
                      <input type="text" id="consult-city" name="city" placeholder="Jakarta Selatan" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-product" class="block text-[11px] font-bold text-gray-700 mb-1">Jenis Produk <span class="text-brand-red">*</span></label>
                      <div class="relative">
                        <select id="consult-product" name="product" required class="w-full appearance-none rounded-xl border border-gray-200 bg-slate-50 pl-3 pr-8 py-2 text-xs sm:text-sm text-brand-dark focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all">
                          <option value="" selected disabled>Pilih Produk</option>
                          <option value="Kaos">Kaos</option>
                          <option value="Poloshirt">Poloshirt</option>
                          <option value="Kemeja">Kemeja</option>
                          <option value="Produk Lainnya">Produk Lainnya</option>
                        </select>
                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
                      </div>
                    </div>
                    <div>
                      <label for="consult-qty" class="block text-[11px] font-bold text-gray-700 mb-1">Estimasi Jumlah <span class="text-brand-red">*</span></label>
                      <div class="relative">
                        <select id="consult-qty" name="qty" required class="w-full appearance-none rounded-xl border border-gray-200 bg-slate-50 pl-3 pr-8 py-2 text-xs sm:text-sm text-brand-dark focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all">
                          <option value="" selected disabled>Pilih Jumlah</option>
                          <option value="20 - 50 pcs">20 - 50 pcs</option>
                          <option value="51 - 150 pcs">51 - 150 pcs</option>
                          <option value="151 - 500 pcs">151 - 500 pcs</option>
                          <option value="501 - 1.000 pcs">501 - 1.000 pcs</option>
                          <option value="Lebih dari 1.000 pcs">Lebih dari 1.000 pcs</option>
                        </select>
                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
                      </div>
                    </div>
                  </div>

                  <div>
                    <label for="consult-notes" class="block text-[11px] font-bold text-gray-700 mb-1">Detail Kebutuhan &amp; Referensi Desain</label>
                    <input type="text" id="consult-notes" name="notes" placeholder="Contoh: Polo navy bordir logo dada kiri, target selesai bulan depan..." class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                  </div>

                  <!-- Alert Error Inline -->
                  <div id="consult-error" class="hidden p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold"></div>

                  <button type="submit" id="consult-submit-btn" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white font-extrabold text-xs sm:text-sm py-3 px-5 rounded-xl shadow-red-glow hover:shadow-lg transition-all cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span id="consult-submit-text">Ajukan Konsultasi &amp; Mockup Gratis</span>
                  </button>
                </form>

                <!-- Alert Sukses Inline -->
                <div id="consult-success" class="hidden mt-3 p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs">
                  <div class="flex items-center gap-2 font-extrabold text-green-700 mb-1">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                    <span>Permintaan Konsultasi Berhasil Dikirim!</span>
                  </div>
                  <p id="consult-success-text" class="leading-relaxed"></p>
                  <a id="consult-wa-fallback" href="#" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-1.5 font-bold text-green-700 underline hover:text-green-900">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Klik di sini jika WhatsApp belum terbuka otomatis</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>
