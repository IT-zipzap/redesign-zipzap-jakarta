@php
    $modalTitle = $modalTitle ?? 'Form Konsultasi & Pemesanan';
    $modalSubtitle = $modalSubtitle ?? 'Isi detail kebutuhan seragam Anda. Tim kami akan segera menghubungi Anda dengan penawaran terbaik.';
    $productLabel = $productLabel ?? 'Produk yang Diminati';
    $defaultProduct = $defaultProduct ?? 'Kaos Polo Lacoste Pique';
    $qtyLabel = $qtyLabel ?? 'Estimasi Jumlah (Pcs)';
    $minQty = $minQty ?? 20;
    $defaultQty = $defaultQty ?? 50;
    $notesLabel = $notesLabel ?? 'Catatan Tambahan (Warna, Bordir/Sablon, Deadline)';
    $notesPlaceholder = $notesPlaceholder ?? 'Contoh: Warna hitam & putih dengan bordir logo perusahaan di dada kiri...';
    $submitLabel = $submitLabel ?? 'Kirim Permintaan Penawaran via WhatsApp';
    $withCsrf = $withCsrf ?? true;
    $animateClass = $animateClass ?? 'animate-[fadeIn_0.2s_ease-out]';
@endphp

  <!-- ==================== MODAL FORM PEMESANAN / KONSULTASI ==================== -->
  <div id="order-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 relative {{ $animateClass }}">
      <button type="button" onclick="closeOrderModal()" aria-label="Tutup Modal" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-gray-100 hover:bg-brand-lightRed text-gray-600 hover:text-brand-red flex items-center justify-center transition-colors cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="flex items-center gap-2.5 mb-2">
        <span class="w-2.5 h-2.5 rounded-full bg-brand-red"></span>
        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-red">PT ZIPZAP GARMENT</span>
      </div>
      <h3 class="text-2xl font-extrabold text-brand-dark">{{ $modalTitle }}</h3>
      <p class="text-xs sm:text-sm text-gray-600 mt-1 text-left sm:text-justify sm:hyphens-auto">{{ $modalSubtitle }}</p>

      <form id="order-form" class="mt-5 space-y-4">
        @if ($withCsrf)
          @csrf
        @endif
        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">Nama PIC / Pemesan *</label>
          <input type="text" id="form-name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Perusahaan / Instansi</label>
            <input type="text" id="form-company" placeholder="Nama Perusahaan" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp *</label>
            <input type="tel" id="form-phone" required placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">{{ $productLabel }}</label>
            <input type="text" id="form-product" value="{{ $defaultProduct }}" class="w-full rounded-xl border border-gray-300 bg-gray-50 px-3.5 py-2.5 text-sm font-semibold text-gray-800 focus:border-brand-red focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">{{ $qtyLabel }}</label>
            <input type="number" id="form-qty" min="{{ $minQty }}" value="{{ $defaultQty }}" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">{{ $notesLabel }}</label>
          <textarea id="form-notes" rows="2" placeholder="{{ $notesPlaceholder }}" class="w-full rounded-xl border border-gray-300 px-3.5 py-2 text-sm focus:border-brand-red focus:outline-none"></textarea>
        </div>

        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-brand-red hover:bg-brand-darkRed text-white font-extrabold text-sm py-3.5 rounded-xl shadow-red-glow transition-all cursor-pointer">
          <i class="fa-brands fa-whatsapp text-lg"></i>
          <span>{{ $submitLabel }}</span>
        </button>
      </form>

      <!-- Notifikasi Sukses -->
      <div id="form-success" class="hidden mt-4 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-xs sm:text-sm">
        <div class="flex items-center gap-2 font-extrabold text-green-700 mb-1">
          <i class="fa-solid fa-circle-check text-base"></i>
          <span>Permintaan Berhasil Dicatat!</span>
        </div>
        <p id="form-success-text"></p>
      </div>
    </div>
  </div>
