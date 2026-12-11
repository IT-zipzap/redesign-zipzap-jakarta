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
                'answer' => 'Minimal pemesanan kaos custom menyesuaikan jenis produk dan spesifikasi produksi. Hubungi tim ZIPZAP untuk mendapatkan informasi lebih lanjut.',
            ],
            [
                'id' => 2,
                'tag' => 'Bahan & Sablon',
                'icon' => 'fa-palette',
                'question' => 'Bahan kaos dan jenis sablon apa saja yang tersedia?',
                'answer' => 'ZIPZAP menyediakan beberapa pilihan bahan seperti PE Soft, Cotton Combed, dan Cotton Bamboo, serta teknik sablon seperti Plastisol, Rubber, DTF, dan Discharge.',
            ],
            [
                'id' => 3,
                'tag' => 'Desain & Waktu',
                'icon' => 'fa-clock',
                'question' => 'Apakah tersedia mockup gratis dan berapa lama waktu pengerjaannya?',
                'answer' => 'Konsultasikan kebutuhan desain dan spesifikasi kaos custom bersama tim kami untuk mendapatkan informasi mengenai fasilitas mockup dan estimasi waktu pengerjaan.',
            ],
            [
                'id' => 4,
                'tag' => 'Garansi & Pengiriman',
                'icon' => 'fa-shield-halved',
                'question' => 'Apakah ada garansi kualitas dan bagaimana pengiriman luar kota?',
                'answer' => 'ZIPZAP menerapkan pemeriksaan kualitas sebelum produk dikirim. Informasi mengenai ketentuan garansi dan pengiriman dapat dikonsultasikan dengan tim kami.',
            ],
        ];
    @endphp
    @include('components.shared.faq', [
        'faqId' => 'faq-kaos',
        'badge' => 'FAQ KAOS CUSTOM',
        'faqHeading' => 'Pertanyaan Seputar Produksi Kaos Custom',
        'consultDesc' => 'Tim konsultan konveksi kami siap membantu pemilihan bahan Cotton Combed atau Bamboo, teknik sablon terbaik, hingga penawaran resmi.',
        'consultPoints' => [
            'Gratis konsultasi & mockup desain',
            'Bisa kirim sampel fisik kain & sablon',
            'Dukungan administrasi & faktur B2B',
        ],
        'waText' => 'Halo PT ZIPZAP GARMENT, saya ingin konsultasi pembuatan kaos custom.',
        'faqItems' => $kaosFaqs,
        'faqAllUrl' => route('pages.faq'),
    ])
