    <!-- ========================================================
         SECTION 5: ALUR PRODUKSI TERSTRUKTUR (BG-SLATE-50)
         ======================================================== -->
    @php
        $poloProductionSteps = [
            [
                'num' => '01',
                'icon' => 'fa-comments',
                'title' => 'Konsultasi & Desain',
                'desc' => 'Diskusi model kerah, warna kain, posisi bordir logo, & approval mockup digital.',
                'output' => 'Gratis Mockup & Warna',
                'highlight' => false,
            ],
            [
                'num' => '02',
                'icon' => 'fa-file-signature',
                'title' => 'Estimasi & Kontrak',
                'desc' => 'Penawaran invoice transparan, sample proofing fisik kain, & kepastian timeline.',
                'output' => 'Sample Kain & Quotation',
                'highlight' => false,
            ],
            [
                'num' => '03',
                'icon' => 'fa-gears',
                'title' => 'Proses Produksi Massal',
                'desc' => 'Cutting kain presisi, bordir komputer multi-head otomatis, serta jahit standar distro.',
                'output' => 'Bordir Multi-Head Presisi',
                'highlight' => false,
            ],
            [
                'num' => '04',
                'icon' => 'fa-clipboard-check',
                'title' => 'Quality Control Ketat',
                'desc' => 'Pembersihan sisa benang, inspeksi jahitan, setrika uap, & polybag packing rapi.',
                'output' => 'Inspeksi & Polybag Rapi',
                'highlight' => false,
            ],
            [
                'num' => '05',
                'icon' => 'fa-truck-fast',
                'title' => 'Pengiriman Aman',
                'desc' => 'Ekspedisi terpercaya menjamin pesanan tiba tepat waktu di lokasi kantor Anda.',
                'output' => 'Garansi Tepat Waktu',
                'highlight' => true,
            ],
        ];
    @endphp
    @include('frontend.sections.production-flow', [
        'steps' => $poloProductionSteps,
        'flowHeading' => 'Proses Produksi Kaos Polo Custom yang Terstruktur dan Terjamin',
    ])
