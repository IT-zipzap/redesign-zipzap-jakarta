<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Zipzap</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logos/logo-tab-browser.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        'zipzap-red': '#E01F26',
                        'zipzap-dark': '#0f1115',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-25px)'
                            },
                        }
                    }
                }
            }
        }
    </script>
</head>

<body
    class="bg-zipzap-dark text-white h-screen flex flex-col items-center justify-center p-4 sm:p-6 relative antialiased overflow-hidden">

    <!-- Gradient Background Decors -->
    <div
        class="absolute top-0 left-0 w-[50%] h-[50%] bg-zipzap-red/10 rounded-full blur-[100px] -translate-x-1/4 -translate-y-1/4 pointer-events-none">
    </div>
    <div
        class="absolute bottom-0 right-0 w-[60%] h-[60%] bg-blue-600/10 rounded-full blur-[120px] translate-x-1/4 translate-y-1/4 pointer-events-none">
    </div>

    <div class="w-full max-w-3xl mx-auto flex flex-col items-center text-center relative z-10 py-6 sm:py-10 px-4">

        <!-- Logo -->
        <div class="mb-6 sm:mb-8">
            <img width="1674" height="428" loading="lazy" src="{{ asset('assets/images/logos/logo-navbar.webp') }}" alt="Zipzap Logo"
                class="h-8 sm:h-10 w-auto opacity-90 mx-auto">
        </div>

        <!-- 3D Illustration Container -->
        <div class="relative w-40 sm:w-56 md:w-72 mx-auto mb-6 sm:mb-8 flex-shrink-0">
            <div class="absolute inset-0 bg-zipzap-red/20 blur-[50px] rounded-full scale-90 animate-pulse-slow"></div>
            <img width="640" height="640" loading="lazy" src="{{ asset('assets/images/logos/404-illustration.png') }}" alt="404 Error"
                class="relative z-10 w-full h-auto animate-float drop-shadow-[0_15px_40px_rgba(224,31,38,0.3)]">
        </div>

        <!-- Text Content -->
        <div class="flex flex-col items-center gap-3 sm:gap-5 w-full">
            <h1
                class="text-7xl sm:text-8xl md:text-9xl font-black tracking-tighter text-transparent bg-clip-text bg-gradient-to-b from-white to-white/20 leading-none">
                404
            </h1>

            <div class="space-y-2 px-2 sm:px-4">
                <h2 class="text-lg sm:text-2xl md:text-3xl font-extrabold text-white uppercase tracking-wider">
                    Oops! Halaman Tidak Ditemukan
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-400 font-medium max-w-md mx-auto leading-relaxed">
                    Sepertinya Anda tersesat di ruang hampa. Halaman yang Anda cari tidak ada atau mungkin telah
                    dipindahkan.
                </p>
            </div>

            <div class="pt-2 sm:pt-4">
                <a href="/"
                    class="inline-flex items-center gap-2 px-7 sm:px-9 py-3 sm:py-4 bg-zipzap-red text-white font-black text-[11px] sm:text-xs uppercase tracking-[0.2em] rounded-2xl shadow-[0_10px_40px_rgba(224,31,38,0.4)] hover:shadow-[0_10px_50px_rgba(224,31,38,0.6)] hover:bg-black transition-all duration-300 hover:-translate-y-1">
                    Kembali ke Beranda
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 sm:mt-12 pt-5 sm:pt-6 border-t border-white/5 w-full flex justify-center">
            <p
                class="text-[10px] font-bold text-slate-600 uppercase tracking-widest flex items-center gap-2 flex-wrap justify-center">
                &copy; {{ date('Y') }} Zipzap Corporation <span class="text-zipzap-red">•</span> All Rights Reserved
            </p>
        </div>
    </div>

</body>

</html>
