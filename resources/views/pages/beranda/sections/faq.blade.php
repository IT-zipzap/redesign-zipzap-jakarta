  <!-- ==================== 8B. PERTANYAAN YANG SERING DIAJUKAN (FAQ UMUM) ==================== -->
  @php
      $homeFaqs = [
          [
              'id' => 1,
              'tag' => 'Cara Pemesanan',
              'icon' => 'fa-comments',
              'question' => 'Berapa minimal pemesanan konveksi di ZIPZAP?',
              'answer' => 'Minimal pemesanan menyesuaikan jenis produk dan spesifikasi produksi (umumnya mulai dari 100 pcs per desain). Hubungi tim kami untuk informasi lebih lanjut.',
          ],
          [
              'id' => 2,
              'tag' => 'Sablon & Bordir',
              'icon' => 'fa-palette',
              'question' => 'Apa saja teknik sablon yang tersedia?',
              'answer' => 'Tersedia sablon Plastisol, Rubber, DTF (Direct to Film), Polyflex, Discharge, serta bordir komputer presisi sesuai kebutuhan desain dan bahan.',
          ],
          [
              'id' => 3,
              'tag' => 'Desain Custom',
              'icon' => 'fa-pen-ruler',
              'question' => 'Apakah bisa request desain custom?',
              'answer' => 'Ya, kami melayani pembuatan desain custom sepenuhnya mulai dari warna, model, ukuran, hingga penempatan logo. Tersedia juga layanan gratis mockup 3D.',
          ],
          [
              'id' => 4,
              'tag' => 'Waktu Produksi',
              'icon' => 'fa-clock',
              'question' => 'Berapa lama proses pengerjaannya?',
              'answer' => 'Durasi produksi umumnya berkisar antara 10–14 hari kerja tergantung jenis produk, jumlah pesanan, dan tingkat kompleksitas desain.',
          ],
          [
              'id' => 5,
              'tag' => 'Pengiriman',
              'icon' => 'fa-truck-fast',
              'question' => 'Apakah melayani pengiriman ke luar kota?',
              'answer' => 'Ya, kami melayani pengiriman ke seluruh Indonesia menggunakan ekspedisi darat, laut, maupun udara yang aman dan terpercaya.',
          ],
          ];
  @endphp
  @include('components.shared.faq', [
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
      'faqAllUrl' => route('pages.faq'),
  ])
