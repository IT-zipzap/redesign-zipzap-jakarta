  <!-- ==================== GALERI CUSTOMER (TERHUBUNG KE ADMIN) ==================== -->
  @if(isset($galleries) && $galleries->isNotEmpty())
  <section id="galeri-customer" class="py-12 sm:py-16 lg:py-20 bg-slate-50 border-t border-b border-gray-200/70" style="background-color: #f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red bg-red-100/70 border border-red-200/60 px-4 py-1.5 rounded-full">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Galeri Customer
        </span>
        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-brand-dark leading-tight">
          Dokumentasi Hasil Produksi &amp; <span class="text-brand-red">Klien Kami</span>
        </h2>
        <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-3.5"></div>
      </div>

      <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 sm:overflow-visible [&>*]:min-w-[76vw] [&>*]:max-w-[290px] [&>*]:shrink-0 [&>*]:snap-center sm:[&>*]:min-w-0 sm:[&>*]:w-auto sm:[&>*]:max-w-none">
        @foreach($galleries as $gallery)
          <div class="group relative rounded-2xl overflow-hidden border border-gray-200/80 bg-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 aspect-[4/3]">
            <img
              src="{{ asset(str_starts_with($gallery->image, 'storage/') ? $gallery->image : 'storage/' . $gallery->image) }}"
              alt="{{ $gallery->title ?? 'Galeri Customer Zipzap' }}"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
            >
            @if(!empty($gallery->title))
              <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-4">
                <p class="text-xs sm:text-sm font-bold text-white leading-snug">{{ $gallery->title }}</p>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif
