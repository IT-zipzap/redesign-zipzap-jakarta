  <!-- ==================== JAVASCRIPT INTERAKTIVITAS LENGKAP ==================== -->
  <script>
    const WA_TARGET_NUMBER = "{{ $waNumber }}";

    // 2. Filter Katalog Produk
    const filterButtons = document.querySelectorAll('.filter-btn');
    const catalogCards = document.querySelectorAll('.catalog-card');

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const selected = btn.getAttribute('data-filter');

        // Update state tombol aktif
        filterButtons.forEach(b => {
          b.classList.remove('bg-brand-red', 'text-white', '!text-white', 'shadow-red-soft');
          b.classList.add('bg-white', 'text-gray-700', 'hover:text-brand-red', 'border', 'border-gray-200');
        });
        btn.classList.remove('bg-white', 'text-gray-700', 'hover:text-brand-red', 'border', 'border-gray-200');
        btn.classList.add('bg-brand-red', 'text-white', '!text-white', 'shadow-red-soft');

        // Filter kartu produk
        catalogCards.forEach(card => {
          const category = card.getAttribute('data-category');
          if (selected === 'all' || category === selected) {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        });
      });
    });

    // 4. Modal Pemesanan & Konsultasi
    const orderModal = document.getElementById('order-modal');
    const formProductInput = document.getElementById('form-product');
    const formQtyInput = document.getElementById('form-qty');
    const orderForm = document.getElementById('order-form');
    const formSuccess = document.getElementById('form-success');
    const formSuccessText = document.getElementById('form-success-text');

    function openOrderModal(productName, customQty = null) {
      if (formProductInput) formProductInput.value = productName;
      if (formQtyInput && customQty) formQtyInput.value = customQty;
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

    // Tutup modal saat klik area luar
    if (orderModal) {
      orderModal.addEventListener('click', (e) => {
        if (e.target === orderModal) closeOrderModal();
      });
    }

    // Submit form pemesanan
    if (orderForm) {
      orderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('form-name').value.trim();
        const company = document.getElementById('form-company').value.trim() || 'Personal / Instansi';
        const phone = document.getElementById('form-phone').value.trim();
        const product = formProductInput ? formProductInput.value : '-';
        const qty = formQtyInput ? formQtyInput.value : '-';
        const notes = document.getElementById('form-notes').value.trim() || '-';

        // Tampilkan feedback sukses
        if (formSuccessText && formSuccess) {
          formSuccessText.textContent = `Terima kasih, ${name} (${company}). Permintaan Anda sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT...`;
          formSuccess.classList.remove('hidden');
        }

        // Susun teks pesan WhatsApp rapi
        const waMessage = 
`Halo PT ZIPZAP GARMENT, saya ingin meminta penawaran dan konsultasi produksi:
â€¢ Nama PIC: ${name}
â€¢ Perusahaan / Instansi: ${company}
â€¢ No. WhatsApp: ${phone}
â€¢ Produk: ${product}
â€¢ Estimasi Jumlah: ${qty} pcs
â€¢ Catatan: ${notes}

Mohon info harga resmi dan ketersediaan slot produksinya. Terima kasih!`;

        const waUrl = `https://wa.me/${WA_TARGET_NUMBER}?text=${encodeURIComponent(waMessage)}`;

        // Kirim asynchronous ke backend leads jika ada endpoint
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
              source: 'contact_form',
              metadata: {
                product: product,
                qty: qty,
                notes: notes
              }
            })
          }).catch(() => {});
        } catch (err) {}

        // Buka WhatsApp setelah delay singkat
        setTimeout(() => {
          window.open(waUrl, '_blank');
        }, 800);
      });
    }

    // 4B. Form Konsultasi & Mockup Desain Gratis (Section #konsultasi)
    const consultForm = document.getElementById('consultation-form');
    const consultPhoneInput = document.getElementById('consult-whatsapp');
    const consultError = document.getElementById('consult-error');
    const consultSuccess = document.getElementById('consult-success');
    const consultSuccessText = document.getElementById('consult-success-text');
    const consultWaFallback = document.getElementById('consult-wa-fallback');
    const consultSubmitBtn = document.getElementById('consult-submit-btn');
    const consultSubmitText = document.getElementById('consult-submit-text');

    if (consultPhoneInput) {
      consultPhoneInput.addEventListener('input', () => {
        consultPhoneInput.value = consultPhoneInput.value.replace(/[^0-9]/g, '');
      });
    }

    if (consultForm && consultForm.dataset.bound !== '1') {
      consultForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('consult-name').value.trim();
        const phone = (consultPhoneInput ? consultPhoneInput.value : '').replace(/[^0-9]/g, '');
        const institution = document.getElementById('consult-institution').value.trim();
        const city = document.getElementById('consult-city').value.trim() || '-';
        const product = document.getElementById('consult-product').value;
        const qty = document.getElementById('consult-qty').value;
        const notes = document.getElementById('consult-notes').value.trim() || '-';

        if (consultError) {
          consultError.classList.add('hidden');
          consultError.textContent = '';
        }
        if (consultSuccess) {
          consultSuccess.classList.add('hidden');
        }

        if (!name) {
          if (consultError) {
            consultError.textContent = 'Mohon isi Nama Lengkap / PIC terlebih dahulu.';
            consultError.classList.remove('hidden');
          }
          document.getElementById('consult-name').focus();
          return;
        }

        if (!phone || phone.length < 8 || phone.length > 15) {
          if (consultError) {
            consultError.textContent = 'Mohon masukkan nomor WhatsApp yang valid (8–15 digit angka).';
            consultError.classList.remove('hidden');
          }
          if (consultPhoneInput) consultPhoneInput.focus();
          return;
        }

        if (!product || !qty) {
          if (consultError) {
            consultError.textContent = 'Silakan pilih Jenis Produk dan Estimasi Jumlah (Pcs) terlebih dahulu.';
            consultError.classList.remove('hidden');
          }
          return;
        }

        const waMessage =
`Halo PT ZIPZAP GARMENT, saya ingin konsultasi & request mockup desain gratis:
• Nama PIC: ${name}
• Perusahaan / Instansi: ${institution || 'Personal / Instansi'}
• No. WhatsApp: ${phone}
• Wilayah / Kota: ${city}
• Jenis Produk: ${product}
• Estimasi Jumlah: ${qty}
• Detail Kebutuhan: ${notes}

Mohon dibantu untuk konsultasi desain dan estimasi penawaran harganya. Terima kasih!`;

        const waUrl = `https://wa.me/${WA_TARGET_NUMBER}?text=${encodeURIComponent(waMessage)}`;

        if (consultSubmitBtn) consultSubmitBtn.disabled = true;
        if (consultSubmitText) consultSubmitText.textContent = 'Mengirim...';

        try {
          const response = await fetch('/leads', {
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
            let errorMessage = 'Terjadi kendala saat menyimpan data. Anda tetap dapat melanjutkan konsultasi langsung via WhatsApp.';
            if (response.status === 422) {
              const errData = await response.json().catch(() => null);
              if (errData && errData.message) {
                errorMessage = errData.message;
              }
              if (consultError) {
                consultError.textContent = errorMessage;
                consultError.classList.remove('hidden');
              }
              return;
            }
            if (consultWaFallback) consultWaFallback.href = waUrl;
            if (consultSuccessText && consultSuccess) {
              consultSuccessText.textContent = `Terima kasih, ${name}. Silakan lanjutkan konsultasi Anda ke WhatsApp CS PT ZIPZAP GARMENT.`;
              consultSuccess.classList.remove('hidden');
            }
            window.open(waUrl, '_blank', 'noopener,noreferrer');
            return;
          }

          if (consultWaFallback) consultWaFallback.href = waUrl;
          if (consultSuccessText && consultSuccess) {
            consultSuccessText.textContent = `Terima kasih, ${name}${institution ? ' (' + institution + ')' : ''}. Data konsultasi Anda sudah tercatat dan sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT.`;
            consultSuccess.classList.remove('hidden');
          }

          consultForm.reset();

          setTimeout(() => {
            window.open(waUrl, '_blank', 'noopener,noreferrer');
          }, 500);
        } catch (err) {
          if (consultWaFallback) consultWaFallback.href = waUrl;
          if (consultSuccessText && consultSuccess) {
            consultSuccessText.textContent = `Terima kasih, ${name}. Silakan lanjutkan konsultasi Anda ke WhatsApp CS PT ZIPZAP GARMENT.`;
            consultSuccess.classList.remove('hidden');
          }
          window.open(waUrl, '_blank', 'noopener,noreferrer');
        } finally {
          if (consultSubmitBtn) consultSubmitBtn.disabled = false;
          if (consultSubmitText) consultSubmitText.textContent = 'Ajukan Konsultasi & Mockup Gratis';
        }
      });
    }

    // 5. Animasi Counter Angka Bergerak (Count-Up) dengan Intersection Observer
    function initStatCounters() {
      const counters = document.querySelectorAll('.stat-counter');
      if (!counters.length) return;

      const formatID = (num) => Math.floor(num).toLocaleString('id-ID');

      function animateCounter(counter) {
        const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
        const suffix = counter.getAttribute('data-suffix') || '';
        const duration = 2000; // Durasi 2 detik berjalan halus
        const startTime = performance.now();

        function update(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          // Easing function easeOutExpo agar pergerakan counter halus dan natural
          const easeOut = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
          const currentVal = Math.floor(easeOut * target);

          counter.textContent = formatID(currentVal) + suffix;

          if (progress < 1) {
            requestAnimationFrame(update);
          } else {
            counter.textContent = formatID(target) + suffix;
          }
        }

        requestAnimationFrame(update);
      }

      // Gunakan Intersection Observer agar mulai saat kartu statistik masuk ke viewport
      if ('IntersectionObserver' in window) {
        let hasAnimated = false;
        const observer = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
              hasAnimated = true;
              counters.forEach(animateCounter);
              obs.disconnect();
            }
          });
        }, { threshold: 0.15 });

        const statsSection = document.getElementById('hero-stats') || counters[0];
        observer.observe(statsSection);
      } else {
        // Fallback untuk browser lawas
        counters.forEach(animateCounter);
      }
    }

    // 6. Custom Video Cover Player (Auto-Play Video YouTube saat diklik)
    function playTestimonialVideo(container, videoSrc) {
      if (!container) return;
      container.onclick = null;
      container.classList.remove('cursor-pointer');
      container.innerHTML = `
        <iframe 
          class="w-full h-full" 
          width="560" 
          height="315" 
          src="${videoSrc}" 
          title="YouTube video player" 
          frameborder="0" 
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
          referrerpolicy="strict-origin-when-cross-origin" 
          allowfullscreen>
        </iframe>
      `;
    }

    // 7. Carousel Gambar Tentang Kami (Slider Geser Mulus)
    let currentAboutIndex = 0;
    const totalAboutSlides = 3;
    function slideAboutCarousel(direction) {
      currentAboutIndex = (currentAboutIndex + direction + totalAboutSlides) % totalAboutSlides;
      const track = document.getElementById('about-carousel-track');
      if (track) {
        track.style.transform = `translateX(-${currentAboutIndex * 87}%)`;
      }
    }

    // 8. Filter Wilayah Lokasi Office Representative (Jakarta, Bogor, Depok)
    function switchOfficeRegion(region, btn) {
      document.querySelectorAll('.office-region-btn').forEach(b => {
        b.className = 'office-region-btn px-4 py-1 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-600 hover:border-brand-red hover:text-brand-red transition-all cursor-pointer';
      });
      btn.className = 'office-region-btn px-4 py-1 rounded-full text-xs font-semibold bg-brand-darkRed text-white shadow-xs transition-all cursor-pointer';

      const addressText = document.getElementById('office-address-text');
      const mapIframe = document.getElementById('office-map-iframe');
      const mapLink = document.getElementById('office-map-link');

      if (region === 'jakarta') {
        if (addressText) addressText.textContent = 'Jl. Bintaro Tengah, Jakarta Selatan';
        if (mapIframe) mapIframe.src = 'https://maps.google.com/maps?q=Jl.%20Bintaro%20Tengah%2C%20Pesanggrahan%2C%20Jakarta%20Selatan&z=14&output=embed';
        if (mapLink) mapLink.href = 'https://maps.google.com/?q=Jl.+Bintaro+Tengah,+Pesanggrahan,+Jakarta+Selatan';
      } else if (region === 'bogor') {
        if (addressText) addressText.textContent = 'Kec. Bogor Tengah, Kota Bogor, Jawa Barat';
        if (mapIframe) mapIframe.src = 'https://maps.google.com/maps?q=Bogor%20Tengah%2C%20Kota%20Bogor&z=13&output=embed';
        if (mapLink) mapLink.href = 'https://maps.google.com/?q=Bogor+Tengah,+Kota+Bogor';
      } else if (region === 'depok') {
        if (addressText) addressText.textContent = 'Cinere & Margonda, Kota Depok, Jawa Barat';
        if (mapIframe) mapIframe.src = 'https://maps.google.com/maps?q=Depok%2C%20Jawa%20Barat&z=13&output=embed';
        if (mapLink) mapLink.href = 'https://maps.google.com/?q=Depok,+Jawa+Barat';
      }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initStatCounters);
    } else {
      initStatCounters();
    }
  </script>
