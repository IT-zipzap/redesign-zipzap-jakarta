    <!-- ========================================================
         SECTION 8: PERTANYAAN YANG SERING DIAJUKAN (FAQ KAOS CUSTOM)
         ======================================================== -->
    @php
        $kaosFaqs = [
            [
                'id' => 1,
                'tag' => 'Minimum Order',
                'icon' => 'fa-box-open',
                'question' => 'Berapa minimal order pembuatan kaos custom?',
                'answer' => 'Minimal pemesanan standar mulai dari 50 pcs untuk kaos custom (Oblong, Oversize, Raglan, maupun Lengan Panjang). Anda bebas mengombinasikan berbagai ukuran mulai dari S, M, L, XL, hingga XXL+ dalam satu kali produksi.',
            ],
            [
                'id' => 2,
                'tag' => 'Bahan & Sablon',
                'icon' => 'fa-palette',
                'question' => 'Bahan kaos dan jenis sablon apa saja yang tersedia?',
                'answer' => 'Kami menyediakan bahan PE Soft, Cotton Combed 24s/30s, hingga Cotton Bamboo. Pilihan sablon meliputi Plastisol, Rubber, DTF full-color, Discharge, serta Bordir Komputer multi-head sesuai kebutuhan desain Anda.',
            ],
            [
                'id' => 3,
                'tag' => 'Desain & Waktu',
                'icon' => 'fa-clock',
                'question' => 'Apakah tersedia mockup gratis dan berapa lama waktu pengerjaannya?',
                'answer' => 'Ya! Tim desainer kami siap membuatkan mockup digital gratis sebelum produksi dimulai. Rata-rata waktu pengerjaan berkisar 7 hingga 12 hari kerja tergantung jumlah pesanan dan kerumitan sablon, dengan opsi jalur prioritas untuk event mendesak.',
            ],
            [
                'id' => 4,
                'tag' => 'Garansi & Pengiriman',
                'icon' => 'fa-shield-halved',
                'question' => 'Apakah ada garansi kualitas dan bagaimana pengiriman luar kota?',
                'answer' => 'Kami memberikan garansi 100% perbaikan atau ganti baru apabila terdapat cacat jahitan atau hasil sablon tidak sesuai mockup yang disetujui. Pengiriman mencakup armada langsung untuk Jabodetabek serta ekspedisi kargo terpercaya ke seluruh Indonesia.',
            ],
        ];
    @endphp
    @include('frontend.sections.faq', [
        'faqId' => 'faq-kaos',
        'badge' => 'FAQ KAOS CUSTOM',
        'consultDesc' => 'Tim konsultan konveksi kami siap membantu pemilihan bahan Cotton Combed atau Bamboo, teknik sablon terbaik, hingga penawaran resmi.',
        'consultPoints' => [
            'Gratis konsultasi & mockup desain',
            'Bisa kirim sampel fisik kain & sablon',
            'Dukungan administrasi & faktur B2B',
        ],
        'waText' => 'Halo PT ZIPZAP GARMENT, saya ingin konsultasi pembuatan kaos custom.',
        'faqItems' => $kaosFaqs,
    ])
