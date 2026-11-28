@extends('layout.frontend')

@section('light_hero', '1')
@section('title', $career->title . ' - Karir di Zipzap')
@section('meta_description', $settings['seo_career_detail_description'] ?? 'Bergabung dengan tim Zipzap Corporation. Temukan peluang karir terbaik di dunia konveksi dan garment untuk berkembang bersama kami.')
@push('css')
    <style>
        /* Article Content Styling (Mirroring Blog for consistency) */
        .prose h2 {
            font-size: 1.875rem !important;
            font-weight: 800 !important;
            margin-top: 2rem !important;
            margin-bottom: 1rem !important;
            color: #1e293b !important;
            line-height: 1.3 !important;
        }

        .prose h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.75rem !important;
            color: #334155 !important;
            line-height: 1.3 !important;
        }

        .prose h4 {
            font-size: 1.25rem !important;
            font-weight: 600 !important;
            margin-top: 1rem !important;
            margin-bottom: 0.5rem !important;
            color: #475569 !important;
            line-height: 1.3 !important;
        }

        .prose p {
            margin-bottom: 1.25rem !important;
            line-height: 1.7 !important;
            color: #475569 !important;
        }

        .prose ul {
            list-style-type: disc !important;
            padding-left: 1.5rem !important;
            margin-bottom: 1.25rem !important;
            display: block !important;
        }

        .prose ol {
            list-style-type: decimal !important;
            padding-left: 1.5rem !important;
            margin-bottom: 1.25rem !important;
            display: block !important;
        }

        .prose li {
            margin-bottom: 0.5rem !important;
            display: list-item !important;
            color: #475569 !important;
        }

        .prose blockquote {
            border-left: 4px solid #EF4444 !important;
            padding-left: 1rem !important;
            font-style: italic !important;
            color: #64748b !important;
            margin: 2rem 0 !important;
        }

        .prose strong {
            font-weight: 700 !important;
            color: #1e293b !important;
        }

        /* Table Styles */
        .prose table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin: 2rem 0 !important;
        }

        .prose table th,
        .prose table td {
            border: 1px solid #e2e8f0 !important;
            padding: 1rem !important;
            text-align: left !important;
        }

        .prose table th {
            background-color: #f8fafc !important;
            font-weight: 700 !important;
            color: #1e293b !important;
        }

        .career-hero-gradient {
            background: linear-gradient(135deg, #EB1B21 0%, #8F0D11 100%);
        }

        .animate-float-slow {
            animation: float-slow 8s ease-in-out infinite;
        }

        @@keyframes float-slow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }
    </style>
@endpush

@push('meta')
@php
    $jobSchema = [
        '@type' => 'JobPosting',
        '@id' => url()->current() . '#job',
        'title' => strip_tags($career->title ?? 'Lowongan Pekerjaan'),
        'description' => strip_tags($career->description ?? ''),
        'datePosted' => isset($career->created_at) ? $career->created_at->toDateString() : now()->toDateString(),
        'validThrough' => isset($career->created_at) ? $career->created_at->addMonths(3)->toIso8601String() : now()->addMonths(3)->toIso8601String(),
        'employmentType' => $career->employment_type ?? 'FULL_TIME',
        'experienceRequirements' => strip_tags($career->experience ?? 'Pengalaman relevan'),
        'educationRequirements' => strip_tags($career->education ?? 'SMA/SMK'),
        'hiringOrganization' => [ '@id' => 'https://konveksijakarta.co.id/#organization' ],
        'jobLocation' => [
            [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan',
                    'addressLocality' => 'Jakarta Selatan',
                    'addressRegion' => 'DKI Jakarta',
                    'postalCode' => '12330',
                    'addressCountry' => 'ID'
                ]
            ],
            [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Gg. Antareja No. 25, Jomegatan, Ngestiharjo, Kec. Kasihan',
                    'addressLocality' => 'Kabupaten Bantul',
                    'addressRegion' => 'Daerah Istimewa Yogyakarta',
                    'addressCountry' => 'ID'
                ]
            ]
        ]
    ];

    if (!empty($career->salary)) {
        $jobSchema['baseSalary'] = [
            '@type' => 'MonetaryAmount',
            'currency' => 'IDR',
            'value' => [ '@type' => 'QuantitativeValue', 'value' => strip_tags($career->salary) ]
        ];
    }

    $schemaCareerDetail = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [ $jobSchema ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaCareerDetail !!}
</script>
@endpush

@section('content')
    <!-- Hero Header (Card Style) -->
    <section class="relative pt-24 sm:pt-32 pb-4 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="relative career-hero-gradient rounded-3xl sm:rounded-[3rem] p-6 sm:p-12 lg:p-16 overflow-hidden shadow-2xl shadow-red-900/20">
                <!-- Abstract Decor -->
                <div class="absolute top-0 right-0 w-1/2 h-full bg-white/5 opacity-20 pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none">
                </div>

                <div class="relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-10">
                        <div class="max-w-3xl">
                            <!-- Breadcrumb -->
                            <nav
                                class="flex items-center gap-2 text-white/60 text-xs font-bold uppercase tracking-widest mb-6">
                                <a href="{{ route('career.index') }}" class="hover:text-white transition-colors">Karir</a>
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="text-white">Detail Posisi</span>
                            </nav>

                            <h1
                                class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.1] tracking-tight mb-8">
                                {{ $career->title }}
                            </h1>

                            <div class="flex flex-wrap gap-4">
                                <div
                                    class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-5 py-2.5 rounded-full border border-white/20 text-white text-sm font-bold shadow-lg">
                                    <svg class="w-4 h-4 text-red-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $career->location }}
                                </div>
                                <div
                                    class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-5 py-2.5 rounded-full border border-white/20 text-white text-sm font-bold shadow-lg">
                                    <svg class="w-4 h-4 text-red-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $career->employment_type ?? 'Penuh Waktu' }}
                                </div>
                                @if ($career->salary)
                                    <div
                                        class="flex items-center gap-2 bg-green-500/20 backdrop-blur-md px-5 py-2.5 rounded-full border border-green-500/30 text-green-100 text-sm font-bold shadow-lg">
                                        <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $career->salary }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="hidden lg:block">
                            <div
                                class="bg-white/10 backdrop-blur-xl border border-white/20 p-8 rounded-[2.5rem] shadow-2xl animate-float-slow">
                                <div class="text-white mb-2">
                                    <p class="text-xs font-bold uppercase tracking-[0.2em] opacity-60">Status Rekrutmen</p>
                                    <h3 class="text-2xl font-black">
                                        {{ $career->status == 'open' ? 'Open Hiring' : 'Closed' }}</h3>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full mt-4 overflow-hidden">
                                    <div
                                        class="h-full bg-green-400 w-full animate-pulse shadow-[0_0_15px_rgba(74,222,128,0.5)]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-20 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16">
                <!-- Left: Content area -->
                <div class="lg:w-2/3">
                    <div
                        class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 p-8 sm:p-12 border border-white overflow-hidden relative">
                        <!-- Decorative tag -->
                        <div
                            class="absolute top-0 right-0 py-2 px-10 bg-zipzap-red text-white text-[10px] font-black uppercase tracking-widest rotate-45 transform translate-x-8 translate-y-4">
                            Hot Job
                        </div>

                        <!-- Banner Image if exists -->
                        @if ($career->image)
                            <div
                                class="mb-12 rounded-[2rem] overflow-hidden border-4 border-slate-50 shadow-lg aspect-video lg:aspect-auto lg:h-[400px]">
                                <img src="{{ asset('storage/' . $career->image) }}" class="w-full h-full object-cover"
                                    alt="{{ $career->title }}">
                            </div>
                        @endif

                        <!-- Summary grid -->
                        <div
                            class="grid grid-cols-2 sm:grid-cols-4 gap-6 mb-12 p-8 bg-slate-50 rounded-[2rem] border border-slate-100">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pengalaman
                                </p>
                                <p class="text-sm font-bold text-slate-900">{{ $career->experience ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pendidikan
                                </p>
                                <p class="text-sm font-bold text-slate-900">{{ $career->education ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Lokasi</p>
                                <p class="text-sm font-bold text-slate-900">{{ Str::limit($career->location, 15) }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Diterbitkan
                                </p>
                                <p class="text-sm font-bold text-slate-900">{{ $career->created_at->format('M Y') }}</p>
                            </div>
                        </div>

                        <!-- Description (Rich Text) -->
                        <div class="prose prose-slate max-w-none mb-12">
                            {!! $career->description !!}
                        </div>

                        <!-- Skills Tags -->
                        @if ($career->skills)
                            <div class="pt-10 border-t border-slate-100">
                                <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider mb-6">Keahlian yang
                                    Dibutuhkan:</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($career->skills as $skill)
                                        <span
                                            class="px-5 py-2 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold border border-slate-100 italic transition-all hover:bg-slate-100">#{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: Sticky apply bar -->
                <div class="lg:w-1/3">
                    <div class="sticky top-32 space-y-8">
                        <!-- Application Card -->
                        <div
                            class="bg-white rounded-[2.5rem] p-8 border border-white shadow-2xl shadow-slate-200/60 relative overflow-hidden group">
                            <!-- Background pattern -->
                            <div
                                class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:20px_20px] group-hover:scale-110 transition-transform duration-1000">
                            </div>

                            <h3 class="text-xl font-black text-slate-900 mb-6 relative">Tertarik dengan posisi ini?</h3>
                            <p class="text-sm text-slate-500 font-medium leading-relaxed mb-8 relative">Klik tombol di bawah
                                untuk mengisi formulir lamaran.</p>

                            @php
                                $waLink =
                                    'https://wa.me/6289510530979?text=Halo%20Zipzap%2C%20saya%20tertarik%20melamar%20sebagai%20' .
                                    urlencode($career->title) .
                                    '.';
                                $applyLink = $career->apply_link ?? $waLink;
                            @endphp

                            <a href="{{ $applyLink }}" target="_blank"
                                class="flex items-center justify-center gap-3 w-full py-4 bg-zipzap-red text-white font-black uppercase tracking-widest rounded-2xl shadow-xl shadow-red-200 hover:bg-red-700 transition-all hover:-translate-y-1 active:scale-[0.98]">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.485 8.413-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.305 1.655zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-2.652-.001-5.146 1.031-7.023 2.908-1.877 1.877-2.908 4.37-2.909 7.022.001 2.107.541 3.738 1.531 5.405l-.98 3.58 3.712-.974-.342-.206z">
                                    </path>
                                </svg>
                                Lamar Sekarang
                            </a>

                            <div class="mt-8 flex items-center justify-center gap-4 border-t border-slate-50 pt-8">
                                <div class="text-center">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Proses
                                    </p>
                                    <p class="text-xs font-bold text-slate-900">7-14 Hari</p>
                                </div>
                                <div class="w-px h-8 bg-slate-100"></div>
                                <div class="text-center">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">
                                        Interview</p>
                                    <p class="text-xs font-bold text-slate-900">Offline/Online</p>
                                </div>
                            </div>
                        </div>

                        <!-- Why Join Zipzap Widget -->
                        <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
                            <div
                                class="absolute -top-12 -right-12 w-32 h-32 bg-zipzap-red/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-1000">
                            </div>
                            <h4 class="text-lg font-black mb-6 relative">Keuntungan Gabung:</h4>
                            <ul class="space-y-4 relative">
                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-5 h-5 bg-white/10 rounded-full flex items-center justify-center shrink-0 mt-0.5 text-red-400">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium opacity-80">Lingkungan kerja kreatif & inovatif</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-5 h-5 bg-white/10 rounded-full flex items-center justify-center shrink-0 mt-0.5 text-red-400">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium opacity-80">Pelatihan & pengembangan skill</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Openings -->
            @if ($otherCareers->count() > 0)
                <div class="mt-32">
                    <div class="flex items-center justify-between mb-12">
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Lowongan <span
                                class="text-zipzap-red">Lainnya</span></h2>
                        <a href="{{ route('career.index') }}"
                            class="text-sm font-bold text-slate-400 hover:text-zipzap-red transition-colors flex items-center gap-2">
                            Lihat Semua
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                        @foreach ($otherCareers as $oCareer)
                            <div
                                class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:border-slate-200 transition-all duration-500 group flex flex-col h-full">
                                <div class="relative aspect-[4/5] overflow-hidden bg-slate-100">
                                    <img src="{{ $oCareer->image ? asset('storage/' . $oCareer->image) : asset('storage/site-assets/career_hero.png') }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                        alt="{{ $oCareer->title }}">
                                </div>
                                <div class="p-5 flex flex-col flex-1 text-center">
                                    <h3
                                        class="text-base font-black text-slate-900 leading-tight mb-2 group-hover:text-zipzap-red transition-colors min-h-[2.5rem] flex items-center justify-center">
                                        {{ $oCareer->title }}
                                    </h3>
                                    <div
                                        class="flex items-center justify-center gap-1.5 text-[10px] font-bold text-slate-400 mb-6">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        </svg>
                                        {{ $oCareer->location }}
                                    </div>
                                    <div class="mt-auto pt-4 border-t border-slate-50">
                                        <a href="{{ route('career.show', $oCareer->slug) }}"
                                            class="inline-flex items-center justify-center w-full py-2.5 bg-slate-50 text-slate-900 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-zipzap-red hover:text-white transition-all">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Apply links logic mirroring blog
                const proseContent = document.querySelector('.prose');
                if (proseContent) {
                    const links = proseContent.querySelectorAll('a');
                    links.forEach(link => {
                        link.setAttribute('target', '_blank');
                        link.setAttribute('rel', 'noopener noreferrer');
                    });
                }
            });
        </script>
    @endpush
@endsection
