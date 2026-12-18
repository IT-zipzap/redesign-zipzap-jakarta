  <!-- ==================== JAVASCRIPT INTERAKTIVITAS ==================== -->
  <script>
    const WA_TARGET_NUMBER = "{{ $settings['contact_whatsapp'] ?? '6281288997766' }}";

    // 2. Auto-Sliding Photo Showcase di Hero Tentang Kami
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    let currentHeroSlide = 0;
    let heroSliderInterval;

    function goToHeroSlide(index) {
      currentHeroSlide = index;
      heroSlides.forEach((slide, i) => {
        if (i === index) {
          slide.classList.remove('opacity-0', 'scale-105', 'pointer-events-none');
          slide.classList.add('opacity-100', 'scale-100');
        } else {
          slide.classList.remove('opacity-100', 'scale-100');
          slide.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
        }
      });

      heroDots.forEach((dot, i) => {
        if (i === index) {
          dot.classList.remove('w-2', 'bg-white/60');
          dot.classList.add('w-5', 'bg-brand-red');
        } else {
          dot.classList.remove('w-5', 'bg-brand-red');
          dot.classList.add('w-2', 'bg-white/60');
        }
      });
    }

    function startHeroAutoSlide() {
      heroSliderInterval = setInterval(() => {
        const nextIndex = (currentHeroSlide + 1) % heroSlides.length;
        goToHeroSlide(nextIndex);
      }, 4200);
    }

    if (heroSlides.length > 0) {
      startHeroAutoSlide();
    }

    // 3. Animasi Number Count-Up Statistics Bar
    function animateAboutCounter(el) {
      const target = parseFloat(el.getAttribute('data-target')) || 0;
      const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      const suffix = el.getAttribute('data-suffix') || '';
      const duration = 2000;
      const startTime = performance.now();

      function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOut = 1 - Math.pow(1 - progress, 3);
        const currentVal = easeOut * target;

        if (decimals > 0) {
          el.textContent = currentVal.toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
          }) + suffix;
        } else {
          el.textContent = Math.floor(currentVal).toLocaleString('id-ID') + suffix;
        }

        if (progress < 1) {
          requestAnimationFrame(update);
        } else {
          el.textContent = target.toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
          }) + suffix;
        }
      }

      requestAnimationFrame(update);
    }

    const aboutStatsBar = document.getElementById('about-stats-bar');
    let aboutCountersStarted = false;

    if ('IntersectionObserver' in window && aboutStatsBar) {
      const aboutStatsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !aboutCountersStarted) {
            aboutCountersStarted = true;
            document.querySelectorAll('.about-counter').forEach(counter => {
              animateAboutCounter(counter);
            });
            aboutStatsObserver.disconnect();
          }
        });
      }, { threshold: 0.25 });

      aboutStatsObserver.observe(aboutStatsBar);
    } else {
      document.querySelectorAll('.about-counter').forEach(animateAboutCounter);
    }

    // 4. Interactive Office Representative Map Switcher
    const officeLocationsData = {
      'jakarta-utara': {
        title: 'Cabang Jakarta Utara',
        address: 'Kawasan Kelapa Gading & Sunter Agung, Kota Jakarta Utara, Daerah Khusus Ibukota Jakarta',
        query: 'Kelapa Gading, Jakarta Utara'
      },
      'jakarta-selatan': {
        title: 'Cabang Jakarta Selatan',
        address: 'Jl. Bintaro Tengah, Pesanggrahan, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta',
        query: 'Jl. Bintaro Tengah, Pesanggrahan, Jakarta Selatan'
      },
      'depok': {
        title: 'Cabang Depok',
        address: 'Jl. Margonda Raya, Beji, Kota Depok, Jawa Barat',
        query: 'Jl. Margonda Raya, Depok'
      },
      'bogor': {
        title: 'Cabang Bogor',
        address: 'Jl. Raya Pajajaran, Bogor Tengah, Kota Bogor, Jawa Barat',
        query: 'Jl. Raya Pajajaran, Kota Bogor'
      }
    };

    function selectOfficeLocation(btn, branchKey) {
      const data = officeLocationsData[branchKey];
      if (!data) return;

      document.querySelectorAll('.office-tab').forEach(tab => {
        tab.classList.remove('active', 'bg-brand-red', 'text-white', 'shadow-xs');
        tab.classList.add('bg-gray-100', 'text-gray-700');
      });

      btn.classList.remove('bg-gray-100', 'text-gray-700');
      btn.classList.add('active', 'bg-brand-red', 'text-white', 'shadow-xs');

      const titleEl = document.getElementById('office-branch-title');
      const addrEl = document.getElementById('office-branch-address');
      const linkEl = document.getElementById('office-maps-link');
      const iframeEl = document.getElementById('office-map-iframe');

      if (titleEl) titleEl.textContent = data.title;
      if (addrEl) addrEl.textContent = data.address;
      if (linkEl) linkEl.href = `https://maps.google.com/?q=${encodeURIComponent(data.query)}`;
      if (iframeEl) iframeEl.src = `https://maps.google.com/maps?q=${encodeURIComponent(data.query)}&t=&z=14&ie=UTF8&iwloc=&output=embed`;
    }

    // 5. Modal Pemesanan & Konsultasi WhatsApp
    const orderModal = document.getElementById('order-modal');
    const formProductInput = document.getElementById('form-product');
    const orderForm = document.getElementById('order-form');
    const formSuccess = document.getElementById('form-success');
    const formSuccessText = document.getElementById('form-success-text');

    function openOrderModal(serviceName) {
      if (formProductInput) formProductInput.value = serviceName || 'Konsultasi Umum';
      if (formSuccess) formSuccess.classList.add('hidden');
      if (orderModal) {
        orderModal.classList.remove('hidden');
        orderModal.classList.add('flex');
      }
    }

    function closeOrderModal() {
      if (orderModal) {
        orderModal.classList.add('hidden');
        orderModal.classList.remove('flex');
      }
    }

    if (orderModal) {
      orderModal.addEventListener('click', (e) => {
        if (e.target === orderModal) closeOrderModal();
      });
    }

    if (orderForm) {
      orderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('form-name').value.trim();
        const company = document.getElementById('form-company').value.trim() || 'Personal / Instansi';
        const phone = document.getElementById('form-phone').value.trim();
        const product = formProductInput ? formProductInput.value : '-';
        const qty = document.getElementById('form-qty').value;
        const notes = document.getElementById('form-notes').value.trim() || '-';

        if (formSuccessText && formSuccess) {
          formSuccessText.textContent = `Terima kasih, ${name} (${company}). Permintaan Anda sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT...`;
          formSuccess.classList.remove('hidden');
        }

        const waMessage = 
`Halo PT ZIPZAP GARMENT, saya ingin konsultasi kebutuhan seragam:
• Nama PIC: ${name}
• Perusahaan / Instansi: ${company}
• No. WhatsApp: ${phone}
• Layanan: ${product}
• Estimasi Jumlah: ${qty} pcs
• Catatan: ${notes}

Mohon info penawaran harga resmi dan konsultasi sampel bahan. Terima kasih!`;

        const waUrl = `https://wa.me/${WA_TARGET_NUMBER}?text=${encodeURIComponent(waMessage)}`;

        // Kirim asynchronous ke endpoint leads jika ada
        try {
          fetch('/leads', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
              name: name,
              institution: company,
              whatsapp: phone,
              source: 'about_page',
              metadata: { product: product, qty: qty, notes: notes }
            })
          }).catch(() => {});
        } catch (err) {}

        setTimeout(() => {
          window.open(waUrl, '_blank');
        }, 700);
      });
    }

    // === SINKRONISASI SLIDER TARGET MARKET & DYNAMIC IMAGE SYNC ===
    const targetMarketData = [
      {
        icon: 'fa-solid fa-building',
        badge: 'Standar Mutu Seragam Korporat & B2B'
      },
      {
        icon: 'fa-solid fa-landmark',
        badge: 'Pengadaan Resmi BUMN, Dinas & Kementerian'
      },
      {
        icon: 'fa-solid fa-calendar-star',
        badge: 'Produksi Masal Kaos Event & Konser'
      },
      {
        icon: 'fa-solid fa-users',
        badge: 'Family Gathering & Seragam Komunitas'
      },
      {
        icon: 'fa-solid fa-handshake',
        badge: 'Kemitraan White-Label & Vendor B2B'
      }
    ];

    let currentIndex = 0;
    let isAnimating = false;
    const totalSlides = targetMarketData.length;

    // Menghitung lebar langkah pergeseran (lebar 1 kartu + gap) secara dinamis dari DOM
    function getStepWidth() {
      const cards = document.querySelectorAll('.tm-card');
      if (cards.length >= 2) {
        const diff = cards[1].offsetLeft - cards[0].offsetLeft;
        if (diff > 0) return diff;
      }
      const firstCard = cards[0];
      return firstCard ? firstCard.offsetWidth + 24 : 334;
    }

    // Pindah slide langsung ke indeks spesifik
    function goToSlide(index) {
      if (index < 0 || index >= totalSlides) return;
      currentIndex = index;

      // 1. Crossfade foto di sisi kiri
      document.querySelectorAll('.tm-dynamic-img').forEach((img, i) => {
        if (i === index) {
          img.classList.remove('opacity-0', 'scale-105', 'pointer-events-none');
          img.classList.add('opacity-100', 'scale-100');
        } else {
          img.classList.remove('opacity-100', 'scale-100');
          img.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
        }
      });

      // 2. Update teks dan ikon caption badge di bawah foto
      const badgeIcon = document.getElementById('tm-badge-icon');
      const badgeText = document.getElementById('tm-badge-text');
      const badgeContainer = document.getElementById('tm-caption-badge');
      if (badgeIcon && badgeText && targetMarketData[index]) {
        if (badgeContainer) badgeContainer.classList.add('opacity-40');
        setTimeout(() => {
          badgeIcon.className = `${targetMarketData[index].icon} text-red-500 mr-2`;
          badgeText.textContent = targetMarketData[index].badge;
          if (badgeContainer) badgeContainer.classList.remove('opacity-40');
        }, 150);
      }

      // 3. Terapkan warna merah korporat (#EB1B21) pada kartu aktif, dan putih pada kartu non-aktif
      const cards = document.querySelectorAll('.tm-card');
      cards.forEach((card, i) => {
        const title = card.querySelector('.tm-card-title');
        const divider = card.querySelector('.tm-card-divider');
        const desc = card.querySelector('.tm-card-desc');
        const arrow = card.querySelector('.tm-card-arrow');
        const arrowIcon = arrow ? arrow.querySelector('i') : null;

        if (i === index) {
          // Kartu Aktif Merah Korporat
          card.className = 'tm-card active cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-brand-red text-white shadow-2xl shadow-black/40 border-2 border-white/40 ring-2 ring-brand-red/50 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1';
          if (title) title.className = 'tm-card-title text-xl sm:text-2xl font-extrabold leading-tight text-white';
          if (divider) divider.className = 'tm-card-divider w-8 h-1 bg-white rounded-full my-4 transition-colors';
          if (desc) desc.className = 'tm-card-desc text-xs sm:text-sm leading-relaxed text-red-50 font-normal text-left sm:text-justify sm:hyphens-auto';
          if (arrow) arrow.className = 'tm-card-arrow w-9 h-9 rounded-xl bg-white/15 backdrop-blur-xs border border-white/20 text-white flex items-center justify-center text-sm font-bold transition-all';
          if (arrowIcon) arrowIcon.className = 'fa-solid fa-arrow-up-right-from-square text-xs text-white';
        } else {
          // Kartu Non-Aktif Putih Bersih
          card.className = 'tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group';
          if (title) title.className = 'tm-card-title text-xl sm:text-2xl font-extrabold leading-tight text-gray-900 group-hover:text-brand-red transition-colors';
          if (divider) divider.className = 'tm-card-divider w-8 h-1 bg-brand-red rounded-full my-4 transition-colors';
          if (desc) desc.className = 'tm-card-desc text-xs sm:text-sm leading-relaxed text-gray-600 font-normal text-left sm:text-justify sm:hyphens-auto';
          if (arrow) arrow.className = 'tm-card-arrow w-9 h-9 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center text-sm font-bold group-hover:bg-brand-red group-hover:text-white group-hover:border-brand-red transition-all';
          if (arrowIcon) arrowIcon.className = 'fa-solid fa-arrow-up-right-from-square text-xs text-gray-700 group-hover:text-white transition-colors';
        }
      });

      // 4. Pergeseran CSS transform: translateX presisi pada track kartu
      const track = document.getElementById('target-market-track');
      if (track) {
        const stepWidth = getStepWidth();
        track.style.transform = `translateX(-${index * stepWidth}px)`;
      }
    }

    // Navigasi berikutnya (+1 step tepat dengan proteksi isAnimating debounce)
    function nextSlide() {
      if (isAnimating) return;
      isAnimating = true;
      const nextIndex = (currentIndex + 1) % totalSlides;
      goToSlide(nextIndex);
      setTimeout(() => {
        isAnimating = false;
      }, 450);
    }

    // Navigasi sebelumnya (-1 step tepat dengan proteksi isAnimating debounce)
    function prevSlide() {
      if (isAnimating) return;
      isAnimating = true;
      const nextIndex = (currentIndex - 1 + totalSlides) % totalSlides;
      goToSlide(nextIndex);
      setTimeout(() => {
        isAnimating = false;
      }, 450);
    }

    // Daftarkan ke scope global window
    window.nextSlide = nextSlide;
    window.prevSlide = prevSlide;
    window.goToSlide = goToSlide;
    window.navTargetMarket = function(direction) {
      if (direction > 0) nextSlide();
      else prevSlide();
    };
    window.setTargetMarketActive = goToSlide;

    // Update posisi track saat layar di-resize
    window.addEventListener('resize', () => {
      const track = document.getElementById('target-market-track');
      if (track) {
        const stepWidth = getStepWidth();
        track.style.transform = `translateX(-${currentIndex * stepWidth}px)`;
      }
    });
  </script>
