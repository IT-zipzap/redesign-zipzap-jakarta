  <!-- ==================== 8B. PERTANYAAN YANG SERING DIAJUKAN (FAQ UMUM) ==================== -->
  @php
      if (isset($faqs) && $faqs->isNotEmpty()) {
          $homeFaqs = $faqs->values()->map(function ($faq, $index) {
              return [
                  'id' => $faq->id ?? ($index + 1),
                  'tag' => $faq->category ?? 'FAQ Umum',
                  'icon' => 'fa-circle-question',
                  'question' => $faq->question,
                  'answer' => $faq->answer,
              ];
          })->toArray();
      } else {
          $homeFaqs = [
          [
              'id' => 1,
              'tag' => 'Layanan & Produk',
              'icon' => 'fa-shirt',
              'question' => 'Apa saja layanan konveksi yang tersedia di ZIPZAP?',
              'answer' => 'ZIPZAP melayani produksi berbagai kebutuhan apparel, mulai dari kaos, polo shirt, seragam perusahaan, hingga merchandise custom.',
          ],
          [
              'id' => 2,
              'tag' => 'Cara Pemesanan',
              'icon' => 'fa-comments',
              'question' => 'Berapa minimal pemesanan konveksi di ZIPZAP?',
              'answer' => 'Minimal pemesanan menyesuaikan jenis produk dan spesifikasi produksi. Hubungi tim kami untuk informasi lebih lanjut.',
          ],
          [
              'id' => 3,
              'tag' => 'Layanan & Produk',
              'icon' => 'fa-pen-ruler',
              'question' => 'Apakah ZIPZAP melayani pembuatan seragam custom?',
              'answer' => 'Ya, kami melayani pembuatan seragam custom dengan pilihan bahan, warna, desain, dan detail sesuai kebutuhan perusahaan.',
          ],
          [
              'id' => 4,
              'tag' => 'Layanan & Produk',
              'icon' => 'fa-building',
              'question' => 'Apakah ZIPZAP melayani produksi untuk perusahaan dan instansi?',
              'answer' => 'Ya, layanan konveksi ZIPZAP ditujukan untuk memenuhi kebutuhan apparel perusahaan, instansi, komunitas, dan berbagai organisasi.',
          ],
          [
              'id' => 5,
              'tag' => 'Waktu & Pengiriman',
              'icon' => 'fa-truck-fast',
              'question' => 'Berapa lama proses produksi konveksi berlangsung?',
              'answer' => 'Durasi produksi bergantung pada jenis produk, jumlah pesanan, dan tingkat kompleksitas desain. Estimasi waktu akan diinformasikan saat konsultasi.',
          ],
          ];
      }
  @endphp
  @include('frontend.sections.faq', [
      'faqId' => 'faq-beranda',
      'badge' => 'FAQ KONVEKSI ZIPZAP',
      'consultDesc' => 'Tim konsultan PT ZIPZAP GARMENT siap membantu kebutuhan seragam kerja, kaos gathering, polo korporat, hingga penawaran resmi perusahaan Anda.',
      'consultPoints' => [
          'Gratis konsultasi & mockup desain 3D',
          'Tersedia sampel kain & penawaran resmi',
          'Siap faktur pajak & pengadaan B2B',
      ],
      'waText' => 'Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan seragam & konveksi.',
      'faqItems' => $homeFaqs,
  ])
