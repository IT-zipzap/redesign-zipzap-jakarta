@extends('components.layouts.admin')

@section('title', 'Data Leads')
@section('header', 'Data Leads')

@section('content')
    <div x-data="{ filter: 'all' }">

        {{-- Header Card --}}
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 mb-6">
            {{-- Row 1: Title + Export --}}
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-black text-slate-900">Daftar Leads Masuk</h2>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Total: {{ $leads->total() }} entri</p>
                </div>
                <button type="button" 
                    @click="window.location.href = '{{ route('admin.leads.index', array_merge(request()->query(), ['export' => 'excel'])) }}' + (filter !== 'all' ? '&source=' + filter : '')"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest shrink-0 cursor-pointer"
                    style="background-color:#107c41; color:#ffffff;" onmouseover="this.style.backgroundColor='#0a5c30'"
                    onmouseout="this.style.backgroundColor='#107c41'">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </button>
            </div>

            {{-- Divider --}}
            <div class="border-t border-slate-100 mb-5"></div>

            {{-- Row 2: Filters --}}
            <form method="GET" action="{{ route('admin.leads.index') }}" class="flex flex-wrap items-center gap-2.5">

                {{-- Search --}}
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, WA, email..."
                        class="h-9 w-60 bg-white border border-slate-200 rounded-full pl-10 pr-4 text-sm text-slate-700 placeholder-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-zipzap-red focus:border-transparent transition-all">
                </div>

                {{-- Month: Custom Alpine Dropdown (no native select = no browser arrow issue) --}}
                @php
                    $selectedMonthLabel = request('month')
                        ? DateTime::createFromFormat('!m', (int)request('month'))->format('F')
                        : 'Semua Bulan';
                @endphp
                <div x-data="{ open: false, val: '{{ request('month') }}', label: '{{ $selectedMonthLabel }}' }" class="relative">
                    <input type="hidden" name="month" :value="val">
                    <button type="button"
                        @click="open = !open"
                        @click.outside="open = false"
                        class="h-9 min-w-[140px] flex items-center justify-between gap-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-600 cursor-pointer focus:outline-none transition-all">
                        <span x-text="label" class="whitespace-nowrap"></span>
                        <svg :class="open ? 'rotate-180' : ''" class="w-3 h-3 text-slate-400 shrink-0 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak
                        class="absolute z-30 top-10 left-0 bg-white border border-slate-200 rounded-xl shadow-xl py-1 min-w-[140px] max-h-60 overflow-y-auto">
                        <button type="button"
                            @click="val = ''; label = 'Semua Bulan'; open = false"
                            :class="val === '' ? 'bg-slate-100 font-black text-slate-900' : 'text-slate-600 hover:bg-slate-50'"
                            class="w-full text-left px-4 py-2 text-sm transition-colors">Semua Bulan</button>
                        @for($m = 1; $m <= 12; $m++)
                        @php $mVal = sprintf('%02d', $m); $mLabel = DateTime::createFromFormat('!m', $m)->format('F'); @endphp
                        <button type="button"
                            @click="val = '{{ $mVal }}'; label = '{{ $mLabel }}'; open = false"
                            :class="val === '{{ $mVal }}' ? 'bg-slate-100 font-black text-slate-900' : 'text-slate-600 hover:bg-slate-50'"
                            class="w-full text-left px-4 py-2 text-sm transition-colors">{{ $mLabel }}</button>
                        @endfor
                    </div>
                </div>

                {{-- Year: Custom Alpine Dropdown --}}
                @php
                    $selectedYearLabel = request('year') ?: 'Semua Tahun';
                @endphp
                <div x-data="{ open: false, val: '{{ request('year') }}', label: '{{ $selectedYearLabel }}' }" class="relative">
                    <input type="hidden" name="year" :value="val">
                    <button type="button"
                        @click="open = !open"
                        @click.outside="open = false"
                        class="h-9 min-w-[120px] flex items-center justify-between gap-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-600 cursor-pointer focus:outline-none transition-all">
                        <span x-text="label" class="whitespace-nowrap"></span>
                        <svg :class="open ? 'rotate-180' : ''" class="w-3 h-3 text-slate-400 shrink-0 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak
                        class="absolute z-30 top-10 left-0 bg-white border border-slate-200 rounded-xl shadow-xl py-1 min-w-[120px]">
                        <button type="button"
                            @click="val = ''; label = 'Semua Tahun'; open = false"
                            :class="val === '' ? 'bg-slate-100 font-black text-slate-900' : 'text-slate-600 hover:bg-slate-50'"
                            class="w-full text-left px-4 py-2 text-sm transition-colors">Semua Tahun</button>
                        @for($y = date('Y'); $y >= 2024; $y--)
                        <button type="button"
                            @click="val = '{{ $y }}'; label = '{{ $y }}'; open = false"
                            :class="val === '{{ $y }}' ? 'bg-slate-100 font-black text-slate-900' : 'text-slate-600 hover:bg-slate-50'"
                            class="w-full text-left px-4 py-2 text-sm transition-colors">{{ $y }}</button>
                        @endfor
                    </div>
                </div>


                {{-- Filter Button --}}
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-900 hover:bg-zipzap-red text-white text-xs font-black uppercase tracking-widest rounded-lg transition-all"
                    style="height: 36px;">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                    Filter
                </button>

                {{-- Reset Button --}}
                @if (request('search') || request('month') || request('year'))
                    <a href="{{ route('admin.leads.index') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 hover:bg-red-100 text-zipzap-red text-xs font-black uppercase tracking-widest rounded-lg transition-all"
                        style="height: 36px;">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap gap-2 mb-6 bg-white p-2 rounded-2xl border border-slate-100 w-fit">
            <button @click="filter = 'all'"
                :class="filter === 'all' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                Semua <span class="ml-1 opacity-60">({{ $leads->total() }})</span>
            </button>
            <button @click="filter = 'company_profile'"
                :class="filter === 'company_profile' ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                Company Profile <span
                    class="ml-1 opacity-60">({{ $leads->where('source', 'company_profile')->count() }})</span>
            </button>
            <button @click="filter = 'proposal'"
                :class="filter === 'proposal' ? 'bg-purple-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                Proposal <span class="ml-1 opacity-60">({{ $leads->where('source', 'proposal')->count() }})</span>
            </button>
            <button @click="filter = 'contact_form'"
                :class="filter === 'contact_form' ? 'bg-red-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                Contact Form <span class="ml-1 opacity-60">({{ $leads->where('source', 'contact_form')->count() }})</span>
            </button>
            <button @click="filter = 'ads_kaos'"
                :class="filter === 'ads_kaos' ? 'bg-red-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                Ads Kaos <span class="ml-1 opacity-60">({{ $leads->where('source', 'ads_kaos')->count() }})</span>
            </button>
            <button @click="filter = 'ads_polo'"
                :class="filter === 'ads_polo' ? 'bg-red-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                Ads Polo <span class="ml-1 opacity-60">({{ $leads->where('source', 'ads_polo')->count() }})</span>
            </button>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                #</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Nama</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Instansi</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                WhatsApp</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Email</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Sumber</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Detail</th>
                            <th
                                class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($leads as $lead)
                            <tr x-show="filter === 'all' || filter === '{{ $lead->source }}'"
                                class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-xs font-bold text-slate-400">{{ ($leads->currentPage() - 1) * $leads->perPage() + $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-black text-slate-900">{{ $lead->name }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $lead->institution ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if ($lead->whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $lead->whatsapp) }}"
                                            target="_blank"
                                            class="text-sm text-green-600 font-bold hover:underline">{{ $lead->whatsapp }}</a>
                                    @else
                                        <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $lead->email ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if ($lead->source === 'company_profile')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600">Company
                                            Profile</span>
                                    @elseif($lead->source === 'proposal')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-purple-50 text-purple-600">Proposal</span>
                                    @elseif($lead->source === 'ads_polo')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Ads
                                            Polo</span>
                                    @elseif($lead->source === 'ads_kaos')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Ads
                                            Kaos</span>
                                    @elseif($lead->source === 'contact_form_ads')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Contact
                                            Ads</span>
                                    @elseif(str_contains($lead->source, 'warna_'))
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600">{{ str_replace('_', ' ', $lead->source) }}</span>
                                    @elseif(str_contains($lead->source, 'size_chart_'))
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600">{{ str_replace('_', ' ', $lead->source) }}</span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Contact
                                            Form</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($lead->metadata)
                                        <div x-data="{ open: false }" class="relative">
                                            <button @click="open = !open"
                                                class="text-xs font-bold text-blue-600 hover:underline">Lihat
                                                Detail</button>
                                            <div x-show="open" x-cloak @click.away="open = false"
                                                class="absolute z-20 top-8 left-0 bg-white border border-slate-200 rounded-2xl shadow-xl p-4 w-64">
                                                @foreach ($lead->metadata as $key => $val)
                                                    <div class="mb-2 last:mb-0">
                                                        <p
                                                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                            {{ str_replace('_', ' ', $key) }}</p>
                                                        <p class="text-sm text-slate-700 font-medium">{{ $val ?: '-' }}
                                                        </p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 font-medium whitespace-nowrap">
                                    {{ $lead->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-16">
                                    <div class="text-slate-400">
                                        <svg class="w-12 h-12 mx-auto mb-4 opacity-30" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <p class="font-bold">Belum ada data leads.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($leads->hasPages())
                <div
                    class="px-6 py-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-slate-400 font-medium">
                        Menampilkan <span class="font-black text-slate-700">{{ $leads->firstItem() }}</span>–<span
                            class="font-black text-slate-700">{{ $leads->lastItem() }}</span>
                        dari <span class="font-black text-slate-700">{{ $leads->total() }}</span> data
                    </p>
                    <div class="flex items-center gap-1.5">
                        {{-- Prev --}}
                        @if ($leads->onFirstPage())
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-100 cursor-not-allowed">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $leads->previousPageUrl() }}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @php
                            $start = max(1, $leads->currentPage() - 2);
                            $end = min($leads->lastPage(), $leads->currentPage() + 2);
                        @endphp
                        @for ($p = $start; $p <= $end; $p++)
                            @if ($p == $leads->currentPage())
                                <span
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-white text-xs font-black"
                                    style="background-color:#e53e3e;">{{ $p }}</span>
                            @else
                                <a href="{{ $leads->url($p) }}"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-600 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all text-xs font-bold">{{ $p }}</a>
                            @endif
                        @endfor

                        {{-- Next --}}
                        @if ($leads->hasMorePages())
                            <a href="{{ $leads->nextPageUrl() }}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @else
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-100 cursor-not-allowed">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
