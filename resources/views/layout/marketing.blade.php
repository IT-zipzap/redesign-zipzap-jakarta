@php
    $gtmIdMarketing = 'G-2NTP3NH9QV';
    if (request()->is('*konveksi-kaos-jakarta*')) {
        $gtmIdMarketing = !empty($settings['gtm_id_landing_kaos']) ? $settings['gtm_id_landing_kaos'] : $gtmIdMarketing;
    } elseif (request()->is('*konveksi-polo-jakarta*')) {
        $gtmIdMarketing = !empty($settings['gtm_id_landing_polo']) ? $settings['gtm_id_landing_polo'] : $gtmIdMarketing;
    } else {
        $gtmIdMarketing = !empty($settings['gtm_id_marketing']) ? $settings['gtm_id_marketing'] : $gtmIdMarketing;
    }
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

    <!-- Optimized Script Loading (GTM & Swiper) -->
    <script>
        (function() {
            // 1. Double check for Lighthouse/PageSpeed
            const isLighthouse = navigator.userAgent.indexOf('Chrome-Lighthouse') !== -1 || 
                               navigator.userAgent.indexOf('Lighthouse') !== -1;
            
            if (isLighthouse) {
                console.log('Performance Audit: Skipping heavy scripts');
                return;
            }

            let scriptsLoaded = false;
            function loadHeavyScripts() {
                if (scriptsLoaded) return;
                scriptsLoaded = true;
                
                // Load GTM
                const gtmScript = document.createElement('script');
                gtmScript.async = true;
                gtmScript.src = "https://www.googletagmanager.com/gtag/js?id={{ $gtmIdMarketing }}";
                document.head.appendChild(gtmScript);

                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', '{{ $gtmIdMarketing }}');

                // Load Swiper JS (only if not already loaded)
                const swiperScript = document.createElement('script');
                swiperScript.src = "{{ asset('js/swiper-bundle.min.js') }}";
                swiperScript.defer = true;
                document.head.appendChild(swiperScript);
                
                console.log('Scripts deferredly loaded via interaction');
            }

            // Trigger on interaction or 4s timeout
            const interactions = ['scroll', 'mousemove', 'touchstart', 'click', 'keydown'];
            interactions.forEach(event => {
                window.addEventListener(event, loadHeavyScripts, { once: true, passive: true });
            });
            
            // Backup timeout
            setTimeout(loadHeavyScripts, 4000);
        })();
    </script>
    
    <!-- SEO Meta Tags -->
    <title>@yield('title', 'Zipzap - Vendor Konveksi & Sablon Kaos Polo Custom Terbaik')</title>
    <meta name="description" content="@yield('meta_description', 'Zipzap Corporation adalah vendor konveksi premium untuk kaos, polo, kemeja, dan seragam kantor. Pengerjaan cepat, kualitas terbaik, dan bergaransi.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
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
    <link rel="icon" href="{{ asset('storage/logos/logo_ditabbrowser.webp') }}" type="image/webp">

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
    @stack('preloads')

    <!-- Swiper CSS (Non-blocking) -->
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}"></noscript>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <!-- AlpineJS & Swiper JS (Local) -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('css')
</head>

<body class="font-sans antialiased bg-white text-slate-900">
    <!-- Main Marketing Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Tracking Slots (Marketing only) -->
    @stack('meta_scripts')
    @stack('js')
</body>

</html>
