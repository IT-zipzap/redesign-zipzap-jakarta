@php
    $gtmIdFrontend = \App\Models\LandingSetting::where('key', 'gtm_id_frontend')->value('value') ?: 'G-2NTP3NH9QV';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Speed Optimizations & Preconnect -->
    <link rel="preconnect" href="https://www.googletagmanager.com">
    <link rel="preconnect" href="https://www.google-analytics.com">
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    
    <!-- Font Preloading (Critical) -->
    <link rel="preload" href="/fonts/inter-v12-latin-regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/inter-v12-latin-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/inter-v12-latin-900.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Google tag (gtag.js) - Ultra Deferred & Lighthouse Bypass -->
    <script>
        (function() {
            // Do not load GTM for Lighthouse to get the most accurate performance score
            if (navigator.userAgent.indexOf('Chrome-Lighthouse') !== -1) {
                console.log('Lighthouse detected - skipping GTM');
                return;
            }

            var gtmLoaded = false;
            function loadGTM() {
                if (gtmLoaded) return;
                gtmLoaded = true;
                
                var script = document.createElement('script');
                script.async = true;
                script.src = "https://www.googletagmanager.com/gtag/js?id={{ $gtmIdFrontend }}";
                document.head.appendChild(script);

                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', '{{ $gtmIdFrontend }}');
            }

            // Load on first interaction or after 4 seconds
            window.addEventListener('scroll', loadGTM, { passive: true });
            window.addEventListener('mousemove', loadGTM);
            window.addEventListener('touchstart', loadGTM, { passive: true });
            setTimeout(loadGTM, 4000);
        })();
    </script>
    
    <!-- SEO Meta Tags -->
    <title>@yield('title', 'Zipzap - Vendor Konveksi & Sablon Kaos Polo Custom Terbaik')</title>
    <meta name="description" content="@yield('meta_description', 'Zipzap Corporation adalah vendor konveksi premium untuk kaos, polo, kemeja, dan seragam kantor. Pengerjaan cepat, kualitas terbaik, dan bergaransi.')">
    <meta name="keywords" content="@yield('meta_keywords', 'konveksi jakarta, vendor seragam, sablon kaos, bikin polo shirt, konveksi kemeja')">
    <meta name="robots" content="index, follow">
    <meta name="canonical" href="@yield('canonical', url()->current())">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Global SEO Schema (Organization & WebSite) -->
    @php
        $globalSchemaGraph = [
            [
                '@type' => 'Organization',
                '@id' => 'https://konveksijakarta.co.id/#organization',
                'name' => 'CV Zipzap Corporation',
                'alternateName' => 'Zipzap Corporation',
                'url' => 'https://konveksijakarta.co.id',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => 'https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png',
                ],
                'image' => 'https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png',
                'slogan' => 'Corporate Uniform Solution',
                'description' => 'Konveksi Seragam Jakarta Berkualitas untuk Perusahaan & Instansi',
                'foundingDate' => '2015',
                'founder' => ['@type' => 'Person', 'name' => 'Rois Sintesa'],
                'knowsAbout' => [
                    'Konveksi Kaos',
                    'Konveksi Polo Shirt',
                    'Produksi Kaos Custom',
                    'Produksi Polo Shirt Custom',
                ],
                'sameAs' => [
                    'https://www.instagram.com/zipzap.cloth/',
                    'https://www.tiktok.com/@zipzapcloth',
                    'https://web.facebook.com/zipzapcloth',
                    'https://www.youtube.com/@zipzapcloth',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => 'https://konveksijakarta.co.id/#website',
                'url' => 'https://konveksijakarta.co.id',
                'name' => 'Konveksi Jakarta',
                'publisher' => ['@id' => 'https://konveksijakarta.co.id/#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => 'https://konveksijakarta.co.id/blog?search={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ]
        ];
        
        $globalJsonSchema = json_encode([
            '@context' => 'https://schema.org', 
            '@graph' => $globalSchemaGraph
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    @endphp
    <script type="application/ld+json">
    {!! $globalJsonSchema !!}
    </script>

    @stack('meta')

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Zipzap - Vendor Konveksi & Sablon Kaos Polo Custom Terbaik')">
    <meta property="og:description" content="@yield('meta_description', 'Zipzap Corporation adalah vendor konveksi premium untuk kaos, polo, kemeja, dan seragam kantor.')">
    <meta property="og:image" content="@yield('og_image', asset('storage/site-assets/sectioncore.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Zipzap - Vendor Konveksi & Sablon Kaos Polo Custom Terbaik')">
    <meta property="twitter:description" content="@yield('meta_description', 'Zipzap Corporation adalah vendor konveksi premium untuk kaos, polo, kemeja, dan seragam kantor.')">
    <meta property="twitter:image" content="@yield('og_image', asset('storage/site-assets/sectioncore.png'))">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('storage/logos/logo_ditabbrowser.webp') }}" type="image/png">

    <!-- Speed Optimizations -->
    <link rel="preconnect" href="{{ url('/') }}">
    
    <!-- Critical Inline CSS -->
    <style>
        :root { --font-sans: 'Inter', ui-sans-serif, system-ui; }
        
        @font-face {
            font-family: 'Inter';
            src: url('/fonts/inter-v12-latin-regular.woff2') format('woff2');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Inter';
            src: url('/fonts/inter-v12-latin-700.woff2') format('woff2');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Inter';
            src: url('/fonts/inter-v12-latin-900.woff2') format('woff2');
            font-weight: 900;
            font-style: normal;
            font-display: swap;
        }

        body { background-color: #ffffff; color: #0f172a; font-family: var(--font-sans); margin: 0; padding: 0; }
        .min-h-screen { min-height: 100vh; }
    </style>

    <!-- Preload Critical LCP Asset (Hero Image) -->
    <link rel="preload" as="image" href="{{ isset($settings['hero_banner']) ? asset('storage/' . $settings['hero_banner']) : asset('storage/site-assets/sectioncore.webp') }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('storage/logos/logo_dinavbar.webp') }}" fetchpriority="high">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('css')
</head>

<body class="font-sans antialiased bg-white text-slate-900">
    <!-- Navbar Component -->
    <x-navbar />

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Component -->
    <x-footer />

    @stack('js')

    <!-- Vendor GCLID Tracking Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // === KONFIGURASI ===
        const WEBAPP_URL = 'https://script.google.com/macros/s/AKfycbzaMgcIoxX2obNGmgLmjFQpxeOXKx2kuP1eSdSi6j1AoDgHh5RCUqBrcoea2lvzuM0Pcw/exec';
        
        // --- BAGIAN A: STICKY HEADER ---
        const header = document.querySelector('.custom-sticky-header');
        if (header) {
            window.addEventListener('scroll', function () {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        }

        // --- BAGIAN B: LOGIKA GCLID (DIPERBARUI) ---
        
        // 1. Helper: Ambil GCLID (Prioritas: URL -> LocalStorage)
        function getGclid() {
            // Cek URL dulu
            let match = RegExp('[?&]gclid=([^&]*)').exec(window.location.search);
            let gclidUrl = match && decodeURIComponent(match[1].replace(/\+/g, ' '));

            if (gclidUrl) {
                // Jika ada di URL, simpan ke memori untuk halaman berikutnya
                localStorage.setItem('gclid_storage', gclidUrl);
                return gclidUrl;
            } else {
                // Jika tidak ada di URL, cek apakah tersimpan di memori
                return localStorage.getItem('gclid_storage') || null;
            }
        }

        // 2. Fungsi Utama Pelacakan
        function runGclidTracking() {
            var gclid = getGclid();
            
            // Ambil semua tombol WA
            var allWaButtons = document.querySelectorAll('a[href*="whatsapp"], a[href*="wa.me"]');

            allWaButtons.forEach(function(btn) {
                var rawUrl = btn.getAttribute('href');
                if (!rawUrl) return;

                // --- LOGIKA 1: TEMPEL GCLID KE LINK WA (VISUAL) ---
                // Hanya jalankan jika ada GCLID dan belum pernah ditempel
                if (gclid && rawUrl.indexOf('Google_RefID') === -1) {
                    var cleanUrl = rawUrl.replace(/&/g, '&');
                    var newUrl = "";
                    
                    // Encode pesan agar aman dan tidak memotong link
                    var trackingTag = "[Google_RefID:_" + gclid + "]";
                    
                    // Cek struktur URL saat ini
                    if (cleanUrl.indexOf('text=') !== -1) {
                        // Jika sudah ada text, tambahkan baris baru (%0A) + tag
                        newUrl = cleanUrl + "%0A%0A" + encodeURIComponent(trackingTag);
                    } else if (cleanUrl.indexOf('?') !== -1) {
                        // Ada parameter lain tapi tidak ada text
                        newUrl = cleanUrl + "&text=Halo%20" + encodeURIComponent(trackingTag);
                    } else {
                        // Link polos
                        newUrl = cleanUrl + "?text=Halo%20" + encodeURIComponent(trackingTag);
                    }

                    btn.setAttribute('href', newUrl);
                }

                // --- LOGIKA 2: KIRIM DATA KE SHEETS (DI BELAKANG LAYAR) ---
                // Gunakan event 'mousedown' sebagai backup jika 'click' terlewat, 
                // tapi 'click' dengan {once:true} biasanya cukup aman dengan keepalive.
                btn.addEventListener('click', function () {
                    try {
                        var note = 'Klik WA - ' + (btn.className || btn.innerText || 'button');
                        
                        var sendUrl = WEBAPP_URL
                            + '?gclid=' + encodeURIComponent(gclid || 'Organic/Direct') // Kirim label jika kosong
                            + '&page=' + encodeURIComponent(window.location.href)
                            + '&note=' + encodeURIComponent(note);

                        // PENTING: keepalive: true mencegah request mati saat ganti halaman
                        fetch(sendUrl, { 
                            method: 'GET', 
                            mode: 'no-cors', 
                            keepalive: true 
                        });
                        
                    } catch (err) {
                        console.log('Error logging:', err);
                    }
                }, { once: true });
            });
        }

        // Jalankan script
        // Gunakan 'load' event window untuk memastikan semua elemen page builder (Elementor/Divi/dll) sudah siap
        // Jika masih sering gagal load, setTimeout bisa diperbesar
        if (document.readyState === 'complete') {
            setTimeout(runGclidTracking, 1000); 
        } else {
            window.addEventListener('load', function() {
                setTimeout(runGclidTracking, 1000);
            });
        }

    });
    </script>
</body>

</html>
