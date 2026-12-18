@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
@endphp

<div class="bg-white text-brand-dark rounded-2xl overflow-hidden shadow-2xl border border-white/30">
  <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-[#B81217] to-[#5C0609]"></div>
  <div class="p-4 sm:p-5 lg:p-6">
    <div class="flex items-start justify-between gap-3 mb-3.5">
      <div>
        <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark">Form Konsultasi &amp; Mockup Gratis</h3>
        <p class="text-xs text-gray-500 mt-0.5 text-left sm:text-justify sm:hyphens-auto">Isi data kebutuhan Anda untuk mendapatkan mockup dan estimasi terbaik.</p>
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

      <div id="consult-error" class="hidden p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold"></div>

      <button type="submit" id="consult-submit-btn" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white font-extrabold text-xs sm:text-sm py-3 px-5 rounded-xl shadow-red-glow hover:shadow-lg transition-all cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
        <i class="fa-brands fa-whatsapp text-base"></i>
        <span id="consult-submit-text">Ajukan Konsultasi &amp; Mockup Gratis</span>
      </button>
    </form>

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

<script>
(function () {
  var WA_NUMBER = @json($waNumber);
  var form = document.getElementById('consultation-form');
  if (!form || form.dataset.bound === '1') return;
  form.dataset.bound = '1';

  var phoneInput = document.getElementById('consult-whatsapp');
  var errorBox = document.getElementById('consult-error');
  var successBox = document.getElementById('consult-success');
  var successText = document.getElementById('consult-success-text');
  var waFallback = document.getElementById('consult-wa-fallback');
  var submitBtn = document.getElementById('consult-submit-btn');
  var submitText = document.getElementById('consult-submit-text');

  if (phoneInput) {
    phoneInput.addEventListener('input', function () {
      phoneInput.value = phoneInput.value.replace(/[^0-9]/g, '');
    });
  }

  function showError(message) {
    if (!errorBox) return;
    errorBox.textContent = message;
    errorBox.classList.remove('hidden');
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();

    var name = document.getElementById('consult-name').value.trim();
    var phone = (phoneInput ? phoneInput.value : '').replace(/[^0-9]/g, '');
    var institution = document.getElementById('consult-institution').value.trim();
    var city = document.getElementById('consult-city').value.trim() || '-';
    var product = document.getElementById('consult-product').value;
    var qty = document.getElementById('consult-qty').value;
    var notes = document.getElementById('consult-notes').value.trim() || '-';

    if (errorBox) { errorBox.classList.add('hidden'); errorBox.textContent = ''; }
    if (successBox) { successBox.classList.add('hidden'); }

    if (!name) { showError('Mohon isi Nama Lengkap / PIC terlebih dahulu.'); document.getElementById('consult-name').focus(); return; }
    if (!phone || phone.length < 8 || phone.length > 15) { showError('Mohon masukkan nomor WhatsApp yang valid (8–15 digit angka).'); if (phoneInput) phoneInput.focus(); return; }
    if (!product || !qty) { showError('Silakan pilih Jenis Produk dan Estimasi Jumlah (Pcs) terlebih dahulu.'); return; }

    var waMessage = 'Halo PT ZIPZAP GARMENT, saya ingin konsultasi & request mockup desain gratis:\n' +
      '• Nama PIC: ' + name + '\n' +
      '• Perusahaan / Instansi: ' + (institution || 'Personal / Instansi') + '\n' +
      '• No. WhatsApp: ' + phone + '\n' +
      '• Wilayah / Kota: ' + city + '\n' +
      '• Jenis Produk: ' + product + '\n' +
      '• Estimasi Jumlah: ' + qty + '\n' +
      '• Detail Kebutuhan: ' + notes + '\n\n' +
      'Mohon dibantu untuk konsultasi desain dan estimasi penawaran harganya. Terima kasih!';

    var waUrl = 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(waMessage);

    if (submitBtn) submitBtn.disabled = true;
    if (submitText) submitText.textContent = 'Mengirim...';

    try {
      var response = await fetch('/leads', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          name: name,
          institution: institution || null,
          whatsapp: phone,
          source: 'contact_form',
          metadata: {
            wilayah: city,
            jenis_order: product,
            jumlah_pcs: qty,
            kebutuhan_produksi: notes,
            form_section: 'konsultasi_mockup_gratis'
          }
        })
      });

      if (!response.ok) {
        if (response.status === 422) {
          var errData = await response.json().catch(function () { return null; });
          showError(errData && errData.message ? errData.message : 'Terjadi kendala saat menyimpan data. Anda tetap dapat melanjutkan konsultasi langsung via WhatsApp.');
          return;
        }
        if (waFallback) waFallback.href = waUrl;
        if (successText && successBox) {
          successText.textContent = 'Terima kasih, ' + name + '. Silakan lanjutkan konsultasi Anda ke WhatsApp CS PT ZIPZAP GARMENT.';
          successBox.classList.remove('hidden');
        }
        window.open(waUrl, '_blank', 'noopener,noreferrer');
        return;
      }

      if (waFallback) waFallback.href = waUrl;
      if (successText && successBox) {
        successText.textContent = 'Terima kasih, ' + name + (institution ? ' (' + institution + ')' : '') + '. Data konsultasi Anda sudah tercatat dan sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT.';
        successBox.classList.remove('hidden');
      }

      form.reset();

      setTimeout(function () { window.open(waUrl, '_blank', 'noopener,noreferrer'); }, 500);
    } catch (err) {
      if (waFallback) waFallback.href = waUrl;
      if (successText && successBox) {
        successText.textContent = 'Terima kasih, ' + name + '. Silakan lanjutkan konsultasi Anda ke WhatsApp CS PT ZIPZAP GARMENT.';
        successBox.classList.remove('hidden');
      }
      window.open(waUrl, '_blank', 'noopener,noreferrer');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
      if (submitText) submitText.textContent = 'Ajukan Konsultasi & Mockup Gratis';
    }
  });
})();
</script>
