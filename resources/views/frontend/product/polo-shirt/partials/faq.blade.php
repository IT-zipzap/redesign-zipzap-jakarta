    <!-- ========================================================
         SECTION 8: PERTANYAAN YANG SERING DIAJUKAN (FAQ ACCORDION)
         ======================================================== -->
    @php
        $poloFaqs = [
            [
                'id' => 1,
                'tag' => 'Minimum Order',
                'icon' => 'fa-box-open',
                'question' => 'Berapa minimal order pembuatan polo shirt custom?',
                'answer' => 'Minimal pemesanan standar mulai dari 30 pcs untuk polo shirt custom bordir maupun sablon. Anda bebas mengombinasikan berbagai ukuran (S, M, L, XL, hingga XXL+) dalam satu kali pemesanan.',
            ],
            [
                'id' => 2,
                'tag' => 'Garansi Produk',
                'icon' => 'fa-shield-halved',
                'question' => 'Apakah ada garansi jika terdapat cacat produksi atau luntur?',
                'answer' => 'Kami memberikan garansi 100% perbaikan atau ganti baru apabila ditemukan cacat jahitan, bordir tidak sesuai mockup yang disetujui, atau bahan mengalami kerusakan dari pihak produksi.',
            ],
            [
                'id' => 3,
                'tag' => 'Estimasi Waktu',
                'icon' => 'fa-clock',
                'question' => 'Berapa lama waktu pengerjaan produksi polo shirt?',
                'answer' => 'Rata-rata waktu produksi berkisar antara 7 hingga 12 hari kerja tergantung jumlah pesanan dan tingkat kerumitan bordir/kombinasi warna. Untuk kebutuhan mendesak, tersedia opsi jalur prioritas.',
            ],
            [
                'id' => 4,
                'tag' => 'Desain & Sampel',
                'icon' => 'fa-swatchbook',
                'question' => 'Apakah tersedia mockup desain dan konsultasi bahan gratis?',
                'answer' => 'Ya! Tim desainer kami siap membuatkan mockup digital secara gratis dan membantu memilihkan material terbaik seperti Lacoste CVC, Cotton Pique, atau Lacoste Cotton sesuai anggaran perusahaan.',
            ],
            [
                'id' => 5,
                'tag' => 'Pengiriman',
                'icon' => 'fa-truck-fast',
                'question' => 'Bagaimana pengiriman pesanan untuk area Jabodetabek dan luar kota?',
                'answer' => 'Untuk wilayah Jabodetabek kami melayani pengantaran langsung menggunakan armada konveksi. Untuk luar kota hingga seluruh Indonesia, kami bekerja sama dengan ekspedisi kargo darat, laut, dan udara terpercaya.',
            ],
        ];
    @endphp
    @include('frontend.sections.faq', [
        'faqId' => 'faq-polo',
        'badge' => 'FAQ POLO SHIRT',
        'consultDesc' => 'Tim konsultan konveksi kami siap membantu rekomendasi bahan Lacoste, estimasi titik bordir, hingga penawaran resmi.',
        'consultPoints' => [
            'Gratis konsultasi & mockup desain',
            'Bisa kirim sampel fisik kain',
            'Dukungan administrasi & faktur B2B',
        ],
        'faqItems' => $poloFaqs,
    ])
