    <!-- ========================================================
         SECTION 8: PERTANYAAN YANG SERING DIAJUKAN (FAQ ACCORDION)
         ======================================================== -->
    @php
        $poloFaqs = [
            [
                'id' => 1,
                'tag' => 'Minimum Order',
                'icon' => 'fa-box-open',
                'question' => 'Berapa minimal order pembuatan kaos polo custom?',
                'answer' => 'Minimal pemesanan kaos polo custom menyesuaikan jenis bahan, model, dan spesifikasi produksi. Hubungi tim ZIPZAP untuk mendapatkan informasi lebih lanjut.',
            ],
            [
                'id' => 2,
                'tag' => 'Garansi Produk',
                'icon' => 'fa-shield-halved',
                'question' => 'Apakah ada garansi jika terdapat cacat produksi atau luntur?',
                'answer' => 'ZIPZAP menerapkan proses pemeriksaan kualitas sebelum pengiriman. Untuk ketentuan garansi dan penanganan produk, silakan konsultasikan dengan tim kami.',
            ],
            [
                'id' => 3,
                'tag' => 'Estimasi Waktu',
                'icon' => 'fa-clock',
                'question' => 'Berapa lama waktu pengerjaan produksi kaos polo custom?',
                'answer' => 'Waktu pengerjaan bergantung pada jumlah pesanan, model, bahan, dan tingkat kerumitan desain. Estimasi produksi akan diinformasikan saat konsultasi.',
            ],
            [
                'id' => 4,
                'tag' => 'Desain & Sampel',
                'icon' => 'fa-swatchbook',
                'question' => 'Apakah tersedia mockup desain dan konsultasi bahan gratis?',
                'answer' => 'Tim ZIPZAP siap membantu konsultasi desain dan pemilihan bahan. Hubungi tim kami untuk mengetahui fasilitas mockup yang tersedia.',
            ],
            [
                'id' => 5,
                'tag' => 'Pengiriman',
                'icon' => 'fa-truck-fast',
                'question' => 'Bagaimana pengiriman pesanan untuk area Jabodetabek dan luar kota?',
                'answer' => 'ZIPZAP melayani pengiriman pesanan ke berbagai wilayah. Detail pengiriman dapat disesuaikan dengan lokasi dan jumlah pesanan.',
            ],
        ];
    @endphp
    @include('components.shared.faq', [
        'faqId' => 'faq-polo',
        'badge' => 'FAQ POLO SHIRT',
        'faqHeading' => 'Pertanyaan Seputar Produksi Kaos Polo Custom',
        'consultDesc' => 'Tim konsultan konveksi kami siap membantu rekomendasi bahan Lacoste, estimasi titik bordir, hingga penawaran resmi.',
        'consultPoints' => [
            'Gratis konsultasi & mockup desain',
            'Bisa kirim sampel fisik kain',
            'Dukungan administrasi & faktur B2B',
        ],
        'faqItems' => $poloFaqs,
        'faqAllUrl' => route('pages.faq'),
    ])
