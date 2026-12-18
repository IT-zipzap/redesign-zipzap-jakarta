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
                <p class="text-sm text-gray-600 italic leading-relaxed text-left sm:text-justify sm:hyphens-auto">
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
          <p class="text-sm text-gray-600 italic leading-relaxed text-left sm:text-justify sm:hyphens-auto">
            "Alhamdulillah pesan seragam untuk usaha pertama saya, pelayanannya ramah dan gercep banget. Setiap ada progress di-update selalu oleh CS Zip Zap, dan hasilnya oke banget."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">DP</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Dinov Production</h4>
              <p class="text-xs text-gray-500">Pelanggan Terverifikasi — Google Maps</p>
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
          <p class="text-sm text-gray-600 italic leading-relaxed text-left sm:text-justify sm:hyphens-auto">
            "Gila gila asli keren parah nih nggak ada obat emang nih. Untung aku nemu Zipzap ini, penjualnya ramah-ramah. Pokoknya bakal jadi langganan abadi nih. Mantap boss, lanjutkan!"
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-dark text-white font-bold flex items-center justify-center text-sm">HA</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Hamzah Ardika Putra</h4>
              <p class="text-xs text-gray-500">Pelanggan Terverifikasi — Google Maps</p>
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
          <p class="text-sm text-gray-600 italic leading-relaxed text-left sm:text-justify sm:hyphens-auto">
            "Alhamdulillah memuaskan, dan semua sesuai dengan kriteria yang diinginkan. Jangan pernah ragu buat order ke Zipzap karena in syaa Allah nggak mengecewakan. Sukses selalu buat Zipzap, semoga lain kesempatan bisa bekerjasama kembali."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">IM</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Ibtisam Magazine</h4>
              <p class="text-xs text-gray-500">Pelanggan Terverifikasi — Google Maps</p>
            </div>
          </div>
        </div>
        @endif
      </div>

    </div>
  </section>

  @include('components.shared.consultation-cta')
