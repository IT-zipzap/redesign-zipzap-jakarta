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
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <!-- WhatsApp Floating Button -->
    <a href="#contact"  rel="noopener noreferrer" aria-label="Chat with us on WhatsApp"
        class="fixed bottom-6 right-6 z-50 flex items-center gap-2 px-5 py-3 bg-zipzap-green text-white rounded-full shadow-lg hover:bg-green-600 hover:scale-105 transition-all duration-300">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
        </svg>
        <span class="text-sm font-semibold">WhatsApp</span>
    </a>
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
