@php
    $faqId = $faqId ?? 'faq-section';
    $badge = $badge ?? 'FAQ';
    $consultDesc = $consultDesc ?? 'Tim konsultan konveksi kami siap membantu rekomendasi bahan, estimasi produksi, hingga penawaran resmi.';
    $consultPoints = $consultPoints ?? [
        'Gratis konsultasi & mockup desain',
        'Bisa kirim sampel fisik kain',
        'Dukungan administrasi & faktur B2B',
    ];
    $faqItems = $faqItems ?? [];
    $faqHeading = $faqHeading ?? null;
    $faqDescription = $faqDescription ?? null;
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
    $faqWaUrl = $waUrl ?? ('https://wa.me/' . $waNumber . '?text=' . urlencode($waText ?? 'Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan seragam.'));
    $defaultOpenId = $faqItems[0]['id'] ?? 1;
@endphp

    <!-- ========================================================
         SECTION: PERTANYAAN YANG SERING DIAJUKAN (FAQ ACCORDION)
         ======================================================== -->
    <section id="{{ $faqId }}" class="py-10 lg:py-20 bg-gradient-to-b from-[#FFF5F5]/65 via-white to-white relative overflow-hidden border-t border-gray-100"
             data-faq-accordion>
        <!-- Dekorasi Background Halus -->
        <div class="pointer-events-none absolute -top-24 right-0 w-[420px] h-[240px] bg-red-500/5 blur-3xl rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    {{ $badge }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    @if(!empty($faqHeading))
                        {{ $faqHeading }}
                    @else
                        Pertanyaan yang <span class="text-brand-red">Sering Diajukan</span>
                    @endif
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
                @if(!empty($faqDescription))
                    <p class="mt-4 text-sm sm:text-base text-gray-600 leading-relaxed max-w-2xl mx-auto">{{ $faqDescription }}</p>
                @endif
            </div>

            <!-- Split Layout: Kartu Bantuan Cepat (Kiri) + Accordion Interaktif (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-start">
                
                <!-- Kolom Kiri: Kartu Dukungan Konsultasi (Latar Merah Logo & Maroon Blend) -->
                <div class="order-2 lg:order-1 lg:col-span-4 bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] text-white rounded-3xl p-5 sm:p-7 shadow-2xl border border-white/15 relative overflow-hidden">
                    <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.4) 1px, transparent 1px); background-size: 18px 18px;"></div>
                    <div class="pointer-events-none absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-[#5C0609]/60 blur-2xl"></div>
                    <div class="pointer-events-none absolute -top-16 -left-16 w-48 h-48 rounded-full bg-brand-red/35 blur-2xl"></div>

                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-red to-brand-darkRed text-white flex items-center justify-center text-lg shadow-red-glow mb-5">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-red-300 block">KONSULTASI LANGSUNG</span>
                        <h3 class="mt-1.5 text-xl sm:text-2xl font-extrabold leading-snug">
                            Masih Ada Pertanyaan Lain?
                        </h3>
                        <p class="mt-2.5 text-xs sm:text-sm text-gray-300 leading-relaxed text-justify hyphens-auto">
                            {{ $consultDesc }}
                        </p>

                        <div class="mt-5 space-y-2.5 pt-5 border-t border-white/15 text-xs text-gray-200">
                            @foreach($consultPoints as $point)
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-circle-check text-red-400"></i>
                                    <span>{{ $point }}</span>
                                </div>
                            @endforeach
                        </div>

                        <a href="{{ $faqWaUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-6 w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-white hover:bg-red-50 text-brand-red font-extrabold text-xs sm:text-sm shadow-lg transition-all hover:-translate-y-0.5">
                            <i class="fa-brands fa-whatsapp text-green-600 text-base"></i>
                            <span>Tanya CS via WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Accordion FAQ Interaktif -->
                <div class="order-1 lg:order-2 lg:col-span-8 space-y-3">
                    @foreach($faqItems as $faq)
                        @php $isOpen = ($faq['id'] === $defaultOpenId); @endphp
                        <div data-faq-item="{{ $faq['id'] }}"
                             class="rounded-2xl border overflow-hidden transition-all duration-300 {{ $isOpen ? 'bg-white border-brand-red/60 shadow-red-soft ring-1 ring-brand-red/15' : 'bg-white border-gray-200/90 shadow-xs hover:border-red-200 hover:shadow-md' }}">
                            <button type="button"
                                    data-faq-trigger="{{ $faq['id'] }}"
                                    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                    class="w-full px-5 py-4 sm:px-6 sm:py-5 text-left flex items-center justify-between gap-4 transition-colors cursor-pointer">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div data-faq-icon-box
                                         class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-all duration-300 {{ $isOpen ? 'bg-gradient-to-br from-brand-red to-brand-darkRed text-white shadow-sm' : 'bg-brand-lightRed text-brand-red' }}">
                                        <i class="fa-solid {{ $faq['icon'] }} text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-brand-red mb-0.5">
                                            {{ $faq['tag'] }}
                                        </span>
                                        <h3 data-faq-title
                                            class="text-sm sm:text-base font-extrabold leading-snug transition-colors {{ $isOpen ? 'text-brand-red' : 'text-gray-900' }}">
                                            {{ $faq['question'] }}
                                        </h3>
                                    </div>
                                </div>

                                <div data-faq-plus
                                     class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-all duration-300 {{ $isOpen ? 'bg-brand-red text-white rotate-45 shadow-sm' : 'bg-slate-100 text-gray-600' }}">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </div>
                            </button>

                            <div data-faq-panel class="{{ $isOpen ? '' : 'hidden' }}">
                                <div class="px-5 pb-5 sm:px-6 sm:pb-5 pt-0">
                                    <div class="pl-0 sm:pl-[54px] pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed text-justify hyphens-auto">
                                        {{ $faq['answer'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

    <script>
      (function () {
        const root = document.getElementById(@json($faqId));
        if (!root || root.dataset.faqBound === '1') return;
        root.dataset.faqBound = '1';

        const items = root.querySelectorAll('[data-faq-item]');
        const activeCardClasses = ['border-brand-red/60', 'shadow-red-soft', 'ring-1', 'ring-brand-red/15'];
        const inactiveCardClasses = ['border-gray-200/90', 'shadow-xs', 'hover:border-red-200', 'hover:shadow-md'];
        const activeIconClasses = ['bg-gradient-to-br', 'from-brand-red', 'to-brand-darkRed', 'text-white', 'shadow-sm'];
        const inactiveIconClasses = ['bg-brand-lightRed', 'text-brand-red'];
        const activePlusClasses = ['bg-brand-red', 'text-white', 'rotate-45', 'shadow-sm'];
        const inactivePlusClasses = ['bg-slate-100', 'text-gray-600'];

        function setItemState(item, open) {
          const trigger = item.querySelector('[data-faq-trigger]');
          const iconBox = item.querySelector('[data-faq-icon-box]');
          const title = item.querySelector('[data-faq-title]');
          const plus = item.querySelector('[data-faq-plus]');
          const panel = item.querySelector('[data-faq-panel]');

          if (trigger) trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
          item.classList.remove(...(open ? inactiveCardClasses : activeCardClasses));
          item.classList.add(...(open ? activeCardClasses : inactiveCardClasses));

          if (iconBox) {
            iconBox.classList.remove(...(open ? inactiveIconClasses : activeIconClasses));
            iconBox.classList.add(...(open ? activeIconClasses : inactiveIconClasses));
          }
          if (title) {
            title.classList.toggle('text-brand-red', open);
            title.classList.toggle('text-gray-900', !open);
          }
          if (plus) {
            plus.classList.remove(...(open ? inactivePlusClasses : activePlusClasses));
            plus.classList.add(...(open ? activePlusClasses : inactivePlusClasses));
          }
          if (panel) {
            panel.classList.toggle('hidden', !open);
          }
        }

        items.forEach((item) => {
          const trigger = item.querySelector('[data-faq-trigger]');
          if (!trigger) return;
          trigger.addEventListener('click', () => {
            const isCurrentlyOpen = trigger.getAttribute('aria-expanded') === 'true';
            items.forEach((other) => setItemState(other, other === item ? !isCurrentlyOpen : false));
          });
        });
      })();
    </script>
