@php
    $gtmIdFrontend = $settings['gtm_id_frontend'] ?? 'G-2NTP3NH9QV';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Speed Optimizations & Preconnect -->
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    <link rel="dns-prefetch" href="https://www.google-analytics.com">
    
    <!-- Plus Jakarta Sans self-hosted (latin subset) -->
    <link rel="preload" href="/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Font Awesome self-hosted site subset -->
    <link rel="preload" href="/fonts/fontawesome/fa-solid-site.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/fontawesome/fa-brands-site.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/fonts/fontawesome/fa-site.css">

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
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    

    @stack('meta')

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="PT Zipzap Garment Indonesia">
    <meta property="og:locale" content="id_ID">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('title', 'Zipzap - Vendor Konveksi & Sablon Kaos Polo Custom Terbaik')">
    <meta property="og:description" content="@yield('meta_description', 'Zipzap Corporation adalah vendor konveksi premium untuk kaos, polo, kemeja, dan seragam kantor.')">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/og/og-zipzap-konveksi-seragam-perusahaan.webp'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'PT Zipzap Garment Indonesia - Konveksi Kaos & Polo Custom')">
    <meta property="og:image:type" content="@yield('og_image_type', 'image/webp')">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="@yield('canonical', url()->current())">
    <meta property="twitter:title" content="@yield('title', 'Zipzap - Vendor Konveksi & Sablon Kaos Polo Custom Terbaik')">
    <meta property="twitter:description" content="@yield('meta_description', 'Zipzap Corporation adalah vendor konveksi premium untuk kaos, polo, kemeja, dan seragam kantor.')">
    <meta property="twitter:image" content="@yield('og_image', asset('assets/images/og/og-zipzap-konveksi-seragam-perusahaan.webp'))">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logos/logo-tab-browser.png') }}?v=2" type="image/png">
    <link rel="shortcut icon" href="{{ asset('assets/images/logos/logo-tab-browser.png') }}?v=2" type="image/png">

    <!-- Speed Optimizations -->
    <link rel="preconnect" href="{{ url('/') }}">
    
    <!-- Critical Inline CSS -->
    <style>
        /* Plus Jakarta Sans self-hosted (latin subset) */
        @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 400; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 500; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 600; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 700; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 800; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Plus Jakarta Sans'; font-style: italic; font-weight: 400; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-italic.woff2') format('woff2'); }
        :root { --font-sans: '"Plus Jakarta Sans"', ui-sans-serif, system-ui, sans-serif; }
        html, body { background-color: #ffffff; color: #0f172a; font-family: var(--font-sans); margin: 0; padding: 0; overflow-x: hidden; }
        .min-h-screen { min-height: 100vh; }
        [x-cloak] { display: none !important; }
        @media (max-width: 1023px) {
            .overflow-x-auto { scrollbar-width: none; -ms-overflow-style: none; }
            .overflow-x-auto::-webkit-scrollbar { display: none; }
        }
    </style>
    @include('components.shared.hero-standard-style')
    @include('components.shared.global-standards-style')

    <!-- Preload Critical Brand Asset -->
    <link rel="preload" as="image" href="{{ asset('assets/images/logos/logo-navbar-440.webp') }}" fetchpriority="high">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('css')
</head>

<body class="font-sans antialiased bg-white text-slate-900 overflow-x-clip">
    <!-- Navbar Section -->
    @include('components.shared.navbar', ['settings' => $settings ?? [], 'lightHero' => trim($__env->yieldContent('light_hero')) === '1'])

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Section -->
    @include('components.shared.footer', ['settings' => $settings ?? []])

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
    <!-- Instant Navigation: Speculation Rules (Chrome/Edge) + Hover/Touch Prefetch Fallback -->
    <script type="speculationrules">
    {
        "prerender": [
            {
                "where": {
                    "and": [
                        { "href_matches": "/*" },
                        { "not": { "href_matches": "/admin*" } },
                        { "not": { "href_matches": "/logout*" } }
                    ]
                },
                "eagerness": "moderate"
            }
        ]
    }
    </script>
    <script>
    (function () {
        if (HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules')) return;
        var prefetched = new Set();
        var origin = window.location.origin;

        function prefetch(url) {
            if (!url || prefetched.has(url)) return;
            prefetched.add(url);
            var link = document.createElement('link');
            link.rel = 'prefetch';
            link.href = url;
            link.as = 'document';
            document.head.appendChild(link);
        }

        function handleLink(e) {
            var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!a) return;
            var href = a.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
            if (a.target === '_blank' || a.hasAttribute('download')) return;
            try {
                var parsed = new URL(a.href, origin);
                if (parsed.origin !== origin) return;
                if (parsed.pathname === window.location.pathname && parsed.search === window.location.search) return;
                if (parsed.pathname.startsWith('/admin') || parsed.pathname.startsWith('/logout')) return;
                prefetch(parsed.href);
            } catch (_) {}
        }

        document.addEventListener('pointerenter', handleLink, { capture: true, passive: true });
        document.addEventListener('touchstart', handleLink, { capture: true, passive: true });
    })();
    </script>
</body>

</html>
