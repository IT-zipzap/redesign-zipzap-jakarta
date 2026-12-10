@extends('layout.frontend')

@section('light_hero', '1')
@section('title', $career->title . ' - Karir di Zipzap')
@section('meta_description', $settings['seo_career_detail_description'] ?? 'Bergabung dengan tim Zipzap Corporation. Temukan peluang karir terbaik di dunia konveksi dan garment untuk berkembang bersama kami.')

@push('css')
<style>
    .prose h2 { font-size: 1.5rem !important; font-weight: 800 !important; margin-top: 1.75rem !important; margin-bottom: 0.75rem !important; color: #0a0a0a !important; }
    .prose h3 { font-size: 1.15rem !important; font-weight: 700 !important; margin-top: 1.25rem !important; margin-bottom: 0.5rem !important; color: #1e293b !important; }
    .prose p { margin-bottom: 1rem !important; line-height: 1.7 !important; color: #64748b !important; font-size: 0.875rem !important; }
    .prose ul { list-style: none !important; padding-left: 0 !important; margin-bottom: 1rem !important; }
    .prose ul li { position: relative; padding-left: 1.5rem !important; margin-bottom: 0.4rem !important; color: #475569 !important; font-size: 0.875rem !important; }
    .prose ul li::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; border-radius: 50%; background: #dc2626; display: flex; align-items: center; justify-content: center; }
    .prose strong { font-weight: 700 !important; color: #1e293b !important; }
    .prose ol { list-style: decimal !important; padding-left: 1.5rem !important; margin-bottom: 1rem !important; }
    .prose ol li { margin-bottom: 0.4rem !important; color: #475569 !important; font-size: 0.875rem !important; }

    /* Photo tilted effect */
    .photo-tilted-wrap {
        position: relative;
        height: 220px;
    }
    .photo-tilted-wrap .photo-back {
        position: absolute;
        inset: 0;
        transform: rotate(3deg) translateX(8px);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }
    .photo-tilted-wrap .photo-front {
        position: absolute;
        inset: 0;
        transform: rotate(-2deg);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0,0,0,0.18);
        border: 3px solid white;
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
        'hiringOrganization' => [ '@id' => 'https://konveksijakarta.co.id/#organization' ],
        'jobLocation' => [[ '@type' => 'Place', 'address' => [ '@type' => 'PostalAddress', 'addressLocality' => 'Jakarta Selatan', 'addressRegion' => 'DKI Jakarta', 'addressCountry' => 'ID' ] ]]
    ];
    $schemaCareerDetail = json_encode(['@context' => 'https://schema.org', '@graph' => [$jobSchema]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaCareerDetail !!}
</script>
@endpush

@section('content')
<div class="bg-slate-50 min-h-screen">

    {{-- ===== TOP HEADER AREA ===== --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 pb-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-5">
            <a href="{{ route('career.index') }}" class="hover:text-[#b91c1c] transition-colors">Karir</a>
            <span>/</span>
            <span class="text-slate-600">Detail Lowongan</span>
        </nav>

        {{-- Title Row --}}
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h1 class="text-3xl sm:text-4xl lg:text-[2.6rem] font-black text-[#0a0a0a] leading-tight tracking-tight">
                    {{ Str::before($career->title, ' ') }}
                    <span class="text-[#b91c1c]">{{ Str::after($career->title, ' ') }}</span>
                </h1>
                {{-- Underline accent --}}
                <div class="mt-2 h-1 w-24 rounded-full bg-[#b91c1c]"></div>
            </div>
            {{-- Open Hiring Badge --}}
            <div class="shrink-0">
                <div class="relative flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24">
                    <div class="absolute inset-0 rounded-full border-4 border-[#b91c1c]/20"></div>
                    <div class="absolute inset-2 rounded-full border-2 border-[#b91c1c]/40"></div>
                    <div class="relative text-center bg-white rounded-full w-16 h-16 sm:w-20 sm:h-20 flex flex-col items-center justify-center shadow ring-2 ring-[#b91c1c]">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#b91c1c] mb-0.5"></div>
                        <span class="text-[8px] sm:text-[9px] font-black text-[#b91c1c] uppercase leading-tight tracking-wide">OPEN<br>HIRING</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info Chips (Lokasi, Tipe, Gaji) --}}
        <div class="flex flex-wrap gap-3">
            <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-4 py-2.5 shadow-sm text-sm font-semibold text-slate-700">
                <span class="text-[#b91c1c] text-base">📍</span>
                {{ $career->location }}
            </div>
            <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-4 py-2.5 shadow-sm text-sm font-semibold text-slate-700">
                <span class="text-orange-500 text-base">🕐</span>
                {{ $career->employment_type ?? 'Penuh Waktu (Full-Time)' }}
            </div>
            @if($career->salary)
            <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-4 py-2.5 shadow-sm text-sm font-semibold text-slate-700">
                <span class="text-green-500 text-base">💵</span>
                {{ $career->salary }}
            </div>
            @endif
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid lg:grid-cols-3 gap-8 items-start">

            {{-- ===== LEFT CONTENT ===== --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Tilted Photo --}}
                @php
                    $heroFallbacks = [
                        asset('storage/site-assets/hero-karir2.webp'),
                        asset('storage/site-assets/career_culture.webp'),
                        asset('storage/site-assets/growth-career.webp'),
                        asset('storage/site-assets/growth-self.webp'),
                        asset('storage/site-assets/growth-impact.webp'),
                    ];
                    $heroImg = $career->image
                        ? asset('storage/' . $career->image)
                        : $heroFallbacks[$career->id % count($heroFallbacks)];
                @endphp
                <div class="photo-tilted-wrap mb-2">
                    <div class="photo-back bg-slate-200">
                        <img src="{{ $heroImg }}" alt="{{ $career->title }}" class="w-full h-full object-cover">
                    </div>
                    <div class="photo-front">
                        <img src="{{ $heroImg }}" alt="{{ $career->title }}" class="w-full h-full object-cover">
                    </div>
                </div>

                {{-- Overview Jabatan Card --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <h3 class="text-sm font-black text-slate-800 mb-4">Overview Jabatan</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="flex flex-col items-center text-center p-3 bg-slate-50 rounded-xl">
                            <div class="text-[#b91c1c] mb-1">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Pengalaman</p>
                            <p class="text-xs font-black text-slate-800 mt-0.5">{{ $career->experience ?? '1 Tahun' }}</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-3 bg-slate-50 rounded-xl">
                            <div class="text-[#b91c1c] mb-1">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            </div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Pendidikan</p>
                            <p class="text-xs font-black text-slate-800 mt-0.5">{{ $career->education ?? 'Min. SMA/SMK' }}</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-3 bg-slate-50 rounded-xl">
                            <div class="text-[#b91c1c] mb-1">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            </div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Lokasi</p>
                            <p class="text-xs font-black text-slate-800 mt-0.5">{{ Str::limit($career->location, 18) }}</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-3 bg-slate-50 rounded-xl">
                            <div class="text-[#b91c1c] mb-1">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Aktif s/d</p>
                            <p class="text-xs font-black text-slate-800 mt-0.5">{{ $career->created_at->addMonths(3)->format('M Y') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <div class="prose max-w-none">
                        {!! $career->description !!}
                    </div>

                    {{-- Skills Tags --}}
                    @if($career->skills)
                    <div class="pt-5 mt-5 border-t border-slate-100">
                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider mb-3">Keahlian Utama</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($career->skills as $skill)
                            <span class="px-4 py-1.5 bg-slate-50 text-slate-600 rounded-full text-xs font-bold border border-slate-200 hover:bg-slate-100 transition-colors">
                                #{{ $skill }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ===== RIGHT STICKY SIDEBAR ===== --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-4">

                    {{-- Apply Card --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-md p-5">
                        <h3 class="text-base font-black text-slate-900 mb-1">Tertarik dengan posisi ini?</h3>
                        <p class="text-xs text-slate-500 mb-4">Klik tombol di bawah untuk mengisi item dan mengirim berkas.</p>

                        @php
                            $waLink = 'https://wa.me/6289510530979?text=Halo%20Zipzap%2C%20saya%20tertarik%20melamar%20sebagai%20' . urlencode($career->title) . '.';
                            $applyLink = $career->apply_link ?? $waLink;
                        @endphp

                        <a href="{{ $applyLink }}" target="_blank"
                            class="flex items-center justify-center gap-2 w-full py-3.5 bg-[#b91c1c] hover:bg-red-700 text-white text-sm font-black uppercase tracking-wider rounded-xl shadow-lg shadow-red-200 transition-all hover:-translate-y-0.5 active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.485 8.413-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.305 1.655zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-2.652-.001-5.146 1.031-7.023 2.908-1.877 1.877-2.908 4.37-2.909 7.022.001 2.107.541 3.738 1.531 5.405l-.98 3.58 3.712-.974-.342-.206z"/></svg>
                            Lamar Sekarang
                        </a>

                        {{-- Process Info --}}
                        <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3">
                            <div class="text-center p-3 bg-slate-50 rounded-xl">
                                <svg class="w-5 h-5 mx-auto text-slate-400 mb-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-[10px] text-slate-400 font-bold">Proses</p>
                                <p class="text-xs font-black text-slate-800">7-14 Hari</p>
                            </div>
                            <div class="text-center p-3 bg-slate-50 rounded-xl">
                                <svg class="w-5 h-5 mx-auto text-slate-400 mb-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-[10px] text-slate-400 font-bold">Interview</p>
                                <p class="text-xs font-black text-slate-800">Online/Offline</p>
                            </div>
                        </div>
                    </div>

                    {{-- Benefits & Perks Card --}}
                    <div class="bg-[#b91c1c] rounded-2xl p-5 text-white">
                        <h4 class="text-sm font-black mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4"/></svg>
                            Benefits &amp; Perks Section
                        </h4>
                        <ul class="space-y-2.5">
                            <li class="flex items-center gap-2 text-xs font-medium text-white/90">
                                <span class="text-sm">🏢</span> Lingkungan kerja kreatif &amp; inovatif
                            </li>
                            <li class="flex items-center gap-2 text-xs font-medium text-white/90">
                                <span class="text-sm">📚</span> Pelatihan &amp; pengembangan skill
                            </li>
                            <li class="flex items-center gap-2 text-xs font-medium text-white/90">
                                <span class="text-sm">🎯</span> Insentif &amp; bonus target
                            </li>
                            <li class="flex items-center gap-2 text-xs font-medium text-white/90">
                                <span class="text-sm">🚀</span> Pengembangan Karier
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>

        {{-- ===== OTHER OPENINGS ===== --}}
        @if($otherCareers->count() > 0)
        @php
            $careerFallbacks = [
                'storage/site-assets/hero-karir2.webp',
                'storage/site-assets/career_culture.webp',
                'storage/site-assets/growth-career.webp',
                'storage/site-assets/growth-self.webp',
                'storage/site-assets/career_hero.webp',
            ];
        @endphp
        <div class="mt-16">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900">
                    Lowongan <span class="text-[#b91c1c]">Lainnya</span>
                </h2>
                <a href="{{ route('career.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#b91c1c] border border-slate-200 hover:border-[#b91c1c] rounded-full px-4 py-2 transition-colors">
                    Lihat Semua
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($otherCareers->take(3) as $oCareer)
                @php
                    $cardImg = $oCareer->image
                        ? asset('storage/' . $oCareer->image)
                        : asset($careerFallbacks[$loop->index % count($careerFallbacks)]);
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col">
                    {{-- Card Image --}}
                    <div class="relative h-44 overflow-hidden bg-slate-100">
                        <img src="{{ $cardImg }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            alt="{{ $oCareer->title }}" loading="lazy">
                        {{-- Status badge --}}
                        @if(($oCareer->status ?? 'open') === 'open')
                        <span class="absolute top-3 left-3 inline-flex items-center gap-1 bg-emerald-500 text-white text-[9px] font-black uppercase tracking-wider rounded-full px-2.5 py-1 shadow">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            Dibuka
                        </span>
                        @endif
                    </div>
                    {{-- Card Body --}}
                    <div class="p-4 flex flex-col flex-1">
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#b91c1c] mb-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#b91c1c]"></span>
                            Lowongan Karir
                        </span>
                        <h3 class="text-sm font-black text-slate-900 leading-snug mb-1 group-hover:text-[#b91c1c] transition-colors flex-1">
                            {{ $oCareer->title }}
                        </h3>
                        <p class="text-[11px] text-slate-400 font-medium mb-3 flex items-center gap-1">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            {{ $oCareer->location }}
                        </p>
                        <a href="{{ route('career.show', $oCareer->slug) }}"
                            class="inline-flex items-center gap-1 text-xs font-bold text-[#b91c1c] hover:underline mt-auto">
                            Lihat Posisi
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
