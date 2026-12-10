  <!-- ==================== TESTIMONI KLIEN ==================== -->
  <section class="py-16 lg:py-20 bg-slate-50 border-t border-gray-200/70" style="background-color: #f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="eyebrow-std mb-3.5">
          <span class="dot"></span> KATA MEREKA TENTANG KAMI
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">
          Dipercaya Berbagai Perusahaan untuk <span class="text-brand-red">Kebutuhan Konveksi</span>
        </h2>
        <div class="h2-underline"></div>
      </div>

      <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 md:mx-0 md:px-0 md:pb-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible mb-4 [&>*]:w-[85vw] [&>*]:max-w-[340px] [&>*]:shrink-0 [&>*]:snap-center md:[&>*]:w-auto md:[&>*]:max-w-none">
        @if(isset($testimonials) && $testimonials->isNotEmpty())
          @foreach($testimonials->take(3) as $item)
            @php
              $initials = collect(explode(' ', trim($item->name ?? 'ZP')))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
              $rating = (int) ($item->rating ?? 5);
            @endphp
            <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-3">
                  <div class="flex items-center gap-1 text-amber-400 text-xs">
                    @for($i = 0; $i < $rating; $i++)
                      <i class="fa-solid fa-star"></i>
                    @endfor
                  </div>
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500">
                    <i class="fa-brands fa-google text-[13px]"></i> Google Review
                  </span>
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
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-1 text-amber-400 text-xs">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500"><i class="fa-brands fa-google text-[13px]"></i> Google Review</span>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed text-justify hyphens-auto">
            "Sudah 4 tahun berturut-turut percayakan pengadaan 1.200 pcs kaos polo seragam kantor ke PT Zipzap Garment. Bahan adem, bordir sangat rapat, dan tidak pernah telat deadline."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">AR</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Andi Rahmadhani</h4>
              <p class="text-xs text-gray-500">Head of General Affairs — Perusahaan Logistik</p>
            </div>
          </div>
        </div>

        <!-- Testimoni 2 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-1 text-amber-400 text-xs">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500"><i class="fa-brands fa-google text-[13px]"></i> Google Review</span>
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
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-1 text-amber-400 text-xs">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500"><i class="fa-brands fa-google text-[13px]"></i> Google Review</span>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed text-justify hyphens-auto">
            "Kualitas jahitan kemeja PDH dan jaket operasional tim lapangan sangat kokoh. Administrasi penawaran dan faktur pajak juga lengkap untuk kebutuhan korporasi."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">BP</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Budi Prasetyo</h4>
              <p class="text-xs text-gray-500">Procurement Manager — Sektor Energi & Konstruksi</p>
            </div>
          </div>
        </div>
        @endif
      </div>

    </div>
  </section>

  @include('frontend.sections.consultation-cta')
