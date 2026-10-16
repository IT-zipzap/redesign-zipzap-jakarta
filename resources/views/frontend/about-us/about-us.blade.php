@extends('layout.frontend')

@section('title', $settings['seo_about_title'] ?? 'Tentang Zipzap - Perjalanan & Dedikasi Kami dalam Dunia Konveksi')
@section('meta_description', $settings['seo_about_description'] ?? 'Pelajari lebih lanjut tentang Zipzap Corporation. Dedikasi kami dalam menghadirkan produk konveksi berkualitas tinggi sejak 2008.')

@push('meta')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@graph": [
    {
      "@type": "AboutPage",
      "@id": "https://konveksijakarta.co.id/about#webpage",
      "url": "https://konveksijakarta.co.id/about",
      "name": "Tentang Kami - Zipzap Corporation",
      "isPartOf": { "@id": "https://konveksijakarta.co.id/#website" },
      "mainEntity": { "@id": "https://konveksijakarta.co.id/#organization" }
    }
  ]
}
</script>
@endpush

@section('content')
    <!-- Hero Section About Us -->
    <section class="relative bg-slate-50 pt-32 pb-24 overflow-hidden">
        <!-- Background Decor -->
        <div class="absolute inset-x-0 top-0 h-96 bg-gradient-to-b from-white to-transparent opacity-80 pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-start">

                <!-- Left Content (Text & Visi Misi) -->
                <div class="text-left">
                    <span
                        class="text-sm font-bold text-zipzap-red tracking-wider uppercase bg-red-50 py-1.5 px-3 rounded-full inline-block mb-4">
                        Lebih Dekat Dengan Kami
                    </span>

                    <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-6 leading-tight">
                        <span class="text-zipzap-red">Corporate Uniform</span> Solution
                    </h1>

                    <p class="text-lg text-slate-500 mb-8 leading-relaxed max-w-lg">
                        Zipzap Corporation adalah perusahaan produksi garmen yang telah memproduksi lebih dari 300.000 pcs
                        produk dari beragam kategori produk untuk dikirim ke berbagai wilayah Indonesia.
                    </p>

                    <!-- Sejarah Singkat -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Sejarah Singkat</h3>
                        <p class="text-slate-600 leading-relaxed max-w-lg">
                            Berdiri pada tahun 2015, berangkat dari banyaknya permasalahan dalam dunia produksi
                            produk-produk garmen/konveksi. Kami melihat adanya kesempatan untuk membuat platform yang bisa
                            membantu sekolah dari berbagai tingkat pendidikan untuk mendapatkan vendor yang dapat diandalkan
                            dan dipercaya dalam memproduksi produk garmen dengan kualitas terbaik.
                            <br><br>

                            Zipzap berkomitmen untuk memberikan pelayanan terbaik kepada klien kami dengan memeberikan
                            respon yang cepat dan pelayanan konsultasi yang baik, jujur, detail, harga yang kompetitif,
                            garansi kesesuaian produk dengan pesanan, dan berkomitmen terhadap ketepatan waktu sesuai
                            kesepakatan.
                        </p>
                    </div>



                    <!-- Visi -->
                    <div class="mb-10">
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Visi Kami</h3>
                        <p class="text-slate-600 leading-relaxed max-w-lg">
                            Menjadi perusahaan penyedia seragam <span> terbaik </span> dan <span> terbesar </span> di
                            Indonesia yang berorientasi kepada kepuasan pelanggan.
                        </p>
                    </div>

                    <!-- Misi (Checklist) -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-slate-900 mb-4">Misi Kami</h3>
                        <div class="grid grid-cols-1 gap-y-3">
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-zipzap-red flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm font-medium text-slate-700">Terus berinovasi, berorientasi pada
                                    kepuasan pelanggan.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-zipzap-red flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm font-medium text-slate-700">Hanya menghasilkan produk kualitas terbaik
                                    seragam.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-zipzap-red flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm font-medium text-slate-700">Terus menumbuhkan kapasitas SDM.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-zipzap-red flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm font-medium text-slate-700">Terus mengembangkan jaringan pemasaran,
                                    distribusi, dan kemitraan</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-zipzap-red flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm font-medium text-slate-700">Berkontribusi melalui program sosial bagi
                                    masyarakat Indonesia.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Corporate Values -->
                    <div class="mb-10">
                        <h3 class="text-xl font-bold text-slate-900 mb-4">IMPACT Values</h3>
                        <div class="space-y-2">
                            <p class="text-sm font-medium text-slate-700"><span class="text-zipzap-red font-bold">I</span> -
                                Integrity</p>
                            <p class="text-sm font-medium text-slate-700"><span class="text-zipzap-red font-bold">M</span> -
                                Market & Customer Focus</p>
                            <p class="text-sm font-medium text-slate-700"><span class="text-zipzap-red font-bold">P</span> -
                                Profesional Excellence</p>
                            <p class="text-sm font-medium text-slate-700"><span class="text-zipzap-red font-bold">A</span> -
                                Attention to Details</p>
                            <p class="text-sm font-medium text-slate-700"><span class="text-zipzap-red font-bold">C</span> -
                                Concistency, Speed, Accuracy</p>
                            <p class="text-sm font-medium text-slate-700"><span class="text-zipzap-red font-bold">T</span> -
                                Transformative Growth</p>
                        </div>
                    </div>

                    <!-- Contact & Company Profile -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-6 border-t border-slate-200">
                        <a href="https://wa.me/6281911377827" target="_blank"
                            class="flex items-center gap-3 group bg-white p-3 pr-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                            <div
                                class="w-10 h-10 rounded-full bg-zipzap-red text-white flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Hubungi Kami</p>
                                <p class="font-bold text-slate-900 group-hover:text-zipzap-red transition-colors">0819 1137
                                    7827</p>
                            </div>
                        </a>

                        <a href="https://wa.me/6282136949734" target="_blank"
                            class="flex items-center gap-3 group bg-white p-3 pr-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                            <div
                                class="w-10 h-10 rounded-full bg-zipzap-red text-white flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Hubungi Kami</p>
                                <p class="font-bold text-slate-900 group-hover:text-zipzap-red transition-colors">0821 3694
                                    9734</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Right Content (Image Collage & Badge + Stats) -->
                <div class="relative mt-10 lg:mt-0 lg:ml-8">
                    <!-- Main Background Container -->
                    <div class="bg-zipzap-red/5 rounded-[3rem] p-5 sm:p-8 relative z-0">

                        <!-- Image Collage -->
                        <div class="relative z-10 grid grid-cols-2 gap-4 items-start mb-10">

                            <!-- Floating Experience Badge (Overlapping Polo Image on Right) -->
                            <div
                                class="absolute bottom-4 sm:bottom-16 right-0 md:-right-8 lg:-right-12 bg-gradient-to-br from-zipzap-red to-red-700 text-white py-3 px-4 sm:py-5 sm:px-6 rounded-2xl shadow-2xl shadow-red-500/30 flex items-center gap-3 z-30 transform hover:scale-105 transition-transform duration-300 animate-bounce-slow">
                                <div class="text-3xl sm:text-5xl font-black tabular-nums tracking-tighter leading-none">
                                    15<span class="text-xl sm:text-3xl">+</span></div>
                                <div class="text-xs sm:text-sm font-bold leading-tight">Tahun Pengalaman<br><span
                                        class="opacity-90 font-normal text-[10px] sm:text-xs">Industri Konveksi</span>
                                </div>
                            </div>

                            <!-- Image Column 1 (2 Images Stacked) -->
                            <div class="space-y-4">
                                <div
                                    class="rounded-3xl overflow-hidden shadow-sm border-4 border-white bg-slate-200 aspect-[4/5] transform hover:-translate-y-2 transition-transform duration-500">
                                    <img src="{{ asset('storage/site-assets/about-us1.jpeg') }}" alt="Produksi Kemeja"
                                        class="w-full h-full object-cover">
                                </div>
                                <div
                                    class="rounded-3xl overflow-hidden shadow-sm border-4 border-white bg-slate-200 aspect-square transform hover:-translate-y-2 transition-transform duration-500">
                                    <img src="{{ asset('storage/site-assets/about-us2.jpeg') }}" alt="Produksi Kaos"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>

                            <!-- Image Column 2 (Taller offset image) -->
                            <div class="pt-20 sm:pt-28 relative">
                                <div
                                    class="rounded-3xl overflow-hidden shadow-sm border-4 border-white bg-slate-200 aspect-[3/4] transform hover:-translate-y-2 transition-transform duration-500">
                                    <img src="{{ asset('storage/site-assets/about-us3.jpeg') }}" alt="Produksi Polo"
                                        class="w-full h-full object-cover filter brightness-105">
                                </div>
                            </div>
                        </div>

                        <!-- Statistics Block (Inside Container, Under Images) -->
                        <div class="relative z-20 bg-white p-6 sm:p-8 rounded-[2rem] shadow-sm border border-white mt-4">
                            <!-- Grid Stats -->
                            <div class="grid grid-cols-2 gap-y-8 gap-x-6 sm:gap-x-8">
                                <!-- Stat 1 -->
                                <div class="text-left">
                                    <p class="text-3xl sm:text-4xl font-extrabold text-zipzap-red mb-1 tabular-nums">
                                        300.000<span class="text-xl sm:text-2xl">+</span></p>
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-800 uppercase tracking-widest leading-tight">
                                        Produk Dihasilkan</p>
                                    <p class="text-[9px] sm:text-[10px] text-slate-500 mt-0.5">Ke Seluruh Indonesia</p>
                                </div>
                                <!-- Stat 2 -->
                                <div class="text-left">
                                    <p class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-1 tabular-nums">
                                        3.500<span class="text-xl sm:text-2xl text-zipzap-red">+</span></p>
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-800 uppercase tracking-widest leading-tight">
                                        Klien & Instansi</p>
                                    <p class="text-[9px] sm:text-[10px] text-slate-500 mt-0.5">Mempercayai Kami</p>
                                </div>
                                <!-- Stat 3 -->
                                <div class="text-left">
                                    <p class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-1 tabular-nums">25<span
                                            class="text-xl sm:text-2xl text-zipzap-red">+</span></p>
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-800 uppercase tracking-widest leading-tight">
                                        Tim Profesional</p>
                                    <p class="text-[9px] sm:text-[10px] text-slate-500 mt-0.5">Siap Melayani Anda</p>
                                </div>
                                <!-- Stat 4 -->
                                <div class="text-left">
                                    <p class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-1 tabular-nums">
                                        5.194<span class="text-xl sm:text-2xl text-zipzap-red">+</span></p>
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-800 uppercase tracking-widest leading-tight">
                                        Berbagai Produk</p>
                                    <p class="text-[9px] sm:text-[10px] text-slate-500 mt-0.5">Desain Dibuat</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Include Navbar styling fix specifically for dark/light backgrounds if needed, but app.css handles it -->

    <style>
        @@keyframes bounce-slow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-bounce-slow {
            animation: bounce-slow 4s ease-in-out infinite;
        }
    </style>

    @include('components.section.contact-cs1')
@endsection
