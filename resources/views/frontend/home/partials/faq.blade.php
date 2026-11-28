  <!-- ==================== 8B. PERTANYAAN YANG SERING DIAJUKAN (FAQ UMUM) ==================== -->
  @php
      $homeFaqs = [
          [
              'id' => 1,
              'tag' => 'Layanan & Produk',
              'icon' => 'fa-shirt',
              'question' => 'Produk konveksi apa saja yang dapat dipesan di PT ZIPZAP GARMENT?',
              'answer' => 'Kami melayani produksi garmen skala besar untuk kebutuhan korporat, instansi, komunitas, maupun event, meliputi Polo Shirt Korporat (Lacoste CVC & Cotton Pique), Kaos Custom (Oblong, Oversize, Raglan, Lengan Panjang), kaos gathering/outing, hingga merchandise promosi.',
          ],
          [
              'id' => 2,
              'tag' => 'Cara Pemesanan',
              'icon' => 'fa-comments',
              'question' => 'Bagaimana alur pemesanan dan berapa minimal ordernya?',
              'answer' => 'Anda cukup berkonsultasi mengenai model, bahan, jumlah, dan desain melalui WhatsApp atau form konsultasi. Tim kami akan membuatkan mockup desain gratis serta penawaran resmi. Minimal order mulai dari 30–36 pcs untuk polo shirt dan 50 pcs untuk kaos custom.',
          ],
          [
              'id' => 3,
              'tag' => 'Harga & Pembayaran',
              'icon' => 'fa-file-invoice-dollar',
              'question' => 'Apakah mendukung administrasi perusahaan, BUMN, dan faktur pajak?',
              'answer' => 'Ya. Sebagai vendor konveksi berbadan hukum PT, kami menyediakan surat penawaran resmi (quotation), invoice, serta kelengkapan administrasi pengadaan B2B dan faktur pajak untuk perusahaan swasta, BUMN, maupun instansi pemerintahan.',
          ],
          [
              'id' => 4,
              'tag' => 'Kualitas & Garansi',
              'icon' => 'fa-shield-halved',
              'question' => 'Apakah tersedia sampel bahan dan garansi apabila terdapat cacat produksi?',
              'answer' => 'Kami menyediakan sampel fisik kain serta digital proofing sebelum produksi massal dimulai. Seluruh hasil produksi melewati Quality Control berlapis dan dilindungi garansi 100% perbaikan atau penggantian bila ditemukan cacat jahitan, sablon, atau bordir dari pihak kami.',
          ],
          [
              'id' => 5,
              'tag' => 'Waktu & Pengiriman',
              'icon' => 'fa-truck-fast',
              'question' => 'Berapa lama waktu produksi dan ke mana saja area pengirimannya?',
              'answer' => 'Estimasi pengerjaan rata-rata 7 hingga 12 hari kerja tergantung jenis produk dan kuantitas pesanan. Kami melayani pengantaran langsung di wilayah Jabodetabek serta pengiriman kargo darat, laut, dan udara ke seluruh Indonesia dengan jaminan tepat waktu.',
          ],
      ];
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
