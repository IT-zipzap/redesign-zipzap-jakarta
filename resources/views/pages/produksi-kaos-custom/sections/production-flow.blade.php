    <!-- ========================================================
         SECTION 7: ALUR PRODUKSI TERSTRUKTUR (BG-SLATE-50)
         ======================================================== -->
    @php
        $productionSteps = [
            [
                'num' => '01',
                'icon' => 'fa-comments',
                'title' => 'Konsultasi',
                'desc' => 'Diskusi spesifikasi model, jumlah pesanan, pemilihan kain, & estimasi timeline pengiriman.',
                'output' => 'Gratis Konsultasi & Mockup',
                'highlight' => false,
            ],
            [
                'num' => '02',
                'icon' => 'fa-swatchbook',
                'title' => 'Sampel & Penawaran',
                'desc' => 'Pemberian mockup digital / proofing fisik sampel kain dan invoice penawaran resmi transparan.',
                'output' => 'Sample & Quotation Resmi',
                'highlight' => false,
            ],
            [
                'num' => '03',
                'icon' => 'fa-gears',
                'title' => 'Produksi & QC',
                'desc' => 'Proses potong kain presisi, sablon/bordir, jahit rapi, serta quality control berlapis setiap helai.',
                'output' => 'QC Berlapis Setiap Unit',
                'highlight' => false,
            ],
            [
                'num' => '04',
                'icon' => 'fa-box-open',
                'title' => 'Packing & Distribusi',
                'desc' => 'Penyetrikaan uap, pelipatan rapi, polybag individual tebal, & pengelompokan ukuran tertata.',
                'output' => 'Polybag & Sorting Ukuran',
                'highlight' => false,
            ],
            [
                'num' => '05',
                'icon' => 'fa-truck-fast',
                'title' => 'Pengiriman',
                'desc' => 'Ekspedisi rekanan terpercaya menjamin pesanan tiba tepat waktu di lokasi Anda se-Indonesia.',
                'output' => 'Garansi Tepat Waktu',
                'highlight' => true,
            ],
        ];
    @endphp
    @include('components.shared.production-flow', [
        'steps' => $productionSteps,
        'flowHeading' => 'Proses Produksi Kaos Custom yang Terstruktur dan Transparan',
        'flowDescription' => 'Setiap pesanan diproses melalui tahapan yang terencana untuk memastikan kualitas produk dan ketepatan waktu pengerjaan.',
    ])
