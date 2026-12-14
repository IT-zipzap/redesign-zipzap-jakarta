@extends('components.layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Overview Dashboard')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-10">
        <h1 class="text-2xl font-black text-slate-900 mb-2">Halo, Admin Zipzap! 👋</h1>
        <p class="text-slate-500">Selamat datang kembali. Berikut adalah ringkasan performa situs Zipzap hari ini.</p>
    </div>
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4 mb-10">
        <!-- Stat: Online Now -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
            </div>
            <div class="flex items-center justify-between mb-4">
                <div class="bg-slate-50 p-3 rounded-2xl text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Online Sekarang</p>
            <p class="text-2xl font-black text-slate-900">{{ number_format($stats['online_now']) }}</p>
        </div>

        <!-- Stat: Today Visitors -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-indigo-50 p-3 rounded-2xl text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Visitor Hari Ini</p>
            <p class="text-2xl font-black text-slate-900">{{ number_format($stats['today_visitors']) }}</p>
        </div>

        <!-- Stat 0: Leads (New) -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-50 p-3 rounded-2xl text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Data Leads</p>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_leads'] }}</p>
        </div>
        <!-- Stat 1 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-red-50 p-3 rounded-2xl text-zipzap-red">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v6h6"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Total Artikel</p>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_blog'] }}</p>
        </div>

        <!-- Stat 2 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-50 p-3 rounded-2xl text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Lowongan Kerja</p>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_career'] }}</p>
        </div>

        <!-- Stat 3 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-amber-50 p-3 rounded-2xl text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Galeri Customer</p>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_gallery'] }}</p>
        </div>

        <!-- Stat 4 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-zipzap-red/10 p-3 rounded-2xl text-zipzap-red">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">Pilihan Produk</p>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_products'] }}</p>
        </div>
    </div>    <!-- Row 1: 7-Day Trend Chart -->
    <div class="mb-8">
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="font-black text-slate-900 uppercase tracking-tight text-sm">Tren Pengunjung (7 Hari Terakhir)</h3>
                    <p class="text-[10px] text-slate-400">Statistik trafik harian berdasarkan volume kunjungan unik.</p>
                </div>
            </div>
            <div class="h-[300px] w-full">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Visitor Countries -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                    <h3 class="font-black text-slate-900 uppercase tracking-tight text-[10px]">Negara Teratas (Hari Ini)</h3>
                </div>
                <div class="p-6 space-y-4 flex-grow">
                    @forelse($stats['top_countries'] as $country)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-3.5 overflow-hidden rounded-sm shadow-sm">
                                <img src="https://flagcdn.com/w40/{{ strtolower($country->country_code) }}.png" 
                                     alt="{{ $country->country }}" class="w-full h-full object-cover">
                            </div>
                            <span class="text-[11px] font-bold text-slate-700">{{ $country->country }}</span>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 bg-slate-50 px-2 py-0.5 rounded-md">{{ $country->total }}</span>
                    </div>
                    @empty
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 py-8">
                        <p class="text-[10px]">Belum ada data negara.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Pages -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                    <h3 class="font-black text-slate-900 uppercase tracking-tight text-[10px]">Halaman Terpopuler (Hari Ini)</h3>
                </div>
                <div class="p-6 space-y-4 flex-grow">
                    @forelse($stats['top_pages'] as $page)
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col gap-1 w-2/3">
                            <span class="text-[11px] font-bold text-slate-700 truncate">{{ $page->path == '/' ? 'Homepage' : '/'.$page->path }}</span>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 bg-slate-50 px-2 py-0.5 rounded-md">{{ $page->total }} hit</span>
                    </div>
                    @empty
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 py-8">
                        <p class="text-[10px]">Belum ada data halaman.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Device & Browser Stats -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                    <h3 class="font-black text-slate-900 uppercase tracking-tight text-[10px]">Perangkat Pengunjung</h3>
                </div>
                <div class="p-8 flex-grow flex flex-col justify-center">
                    @if($stats['device_stats']['total'] > 0)
                        @php 
                            $mobilePercent = round(($stats['device_stats']['mobile'] / $stats['device_stats']['total']) * 100);
                            $desktopPercent = 100 - $mobilePercent;
                        @endphp
                        <div class="space-y-6">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <span class="text-xs font-bold text-slate-700">Smartphone</span>
                                    </div>
                                    <span class="text-xs font-black text-slate-900">{{ $mobilePercent }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-zipzap-red h-full rounded-full" style="width: {{ $mobilePercent }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span class="text-xs font-bold text-slate-700">Desktop / PC</span>
                                    </div>
                                    <span class="text-xs font-black text-slate-900">{{ $desktopPercent }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-slate-800 h-full rounded-full" style="width: {{ $desktopPercent }}%"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 text-center">Belum ada data perangkat.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Articles & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Recent Activity (Articles) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                    <h3 class="font-black text-slate-900 uppercase tracking-tight text-xs">Postingan Terbaru</h3>
                    @if(auth()->user()->role !== 'admin_sales')
                    <a href="/admin/blog" class="text-[10px] font-black text-zipzap-red hover:underline">Semua Artikel</a>
                    @endif
                </div>
                <div class="p-4 flex-grow overflow-auto">
                    <table class="w-full text-left">
                        <tbody class="divide-y divide-slate-50">
                            @forelse($recentBlogs as $blog)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-4">
                                    <p class="text-sm font-bold text-slate-800 line-clamp-1">{{ $blog->title }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $blog->created_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    @if($blog->published_at && $blog->published_at <= now())
                                    <span class="text-[10px] font-black text-green-600 bg-green-50 px-2 py-1 rounded-lg uppercase">Live</span>
                                    @else
                                    <span class="text-[10px] font-black text-amber-600 bg-amber-50 px-2 py-1 rounded-lg uppercase">Draft</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada artikel.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar (Quick Actions) -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="px-8 py-6 border-b border-slate-50">
                    <h3 class="font-black text-slate-900 uppercase tracking-tight text-xs">Aksi Cepat</h3>
                </div>
                <div class="p-6 space-y-3 flex-grow">
                    @if(auth()->user()->role !== 'admin_sales')
                    <a href="{{ route('admin.blog.create') }}" class="w-full bg-slate-900 text-white p-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-3 hover:bg-slate-800 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tulis Artikel Baru
                    </a>
                    @endif
                    <a href="{{ route('admin.leads.index') }}" class="w-full bg-white border-2 border-slate-100 text-slate-700 p-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-3 hover:border-zipzap-red hover:text-zipzap-red transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Lihat Data Leads
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Leads -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Leads -->
        <div class="lg:col-span-3 bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                <h3 class="font-black text-slate-900 uppercase tracking-tight">Leads Terbaru (Calon Customer)</h3>
                @if(auth()->user()->role !== 'editor')
                <a href="/admin/leads" class="text-xs font-black text-zipzap-red hover:underline">Lihat Semua Leads</a>
                @endif
            </div>
            <div class="p-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">
                            <th class="px-4 py-4">Nama / Instansi</th>
                            <th class="px-4 py-4">WhatsApp</th>
                            <th class="px-4 py-4">Sumber</th>
                            <th class="px-4 py-4 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentLeads as $lead)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-4">
                                <p class="text-sm font-bold text-slate-800">{{ $lead->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $lead->institution ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-xs font-bold text-green-600">{{ $lead->whatsapp }}</span>
                            </td>
                            <td class="px-4 py-4">
                                @if($lead->source === 'company_profile')
                                    <span class="text-[9px] font-black text-blue-600 bg-blue-50 px-2 py-1 rounded-lg uppercase">Compro</span>
                                @elseif($lead->source === 'proposal')
                                    <span class="text-[9px] font-black text-purple-600 bg-purple-50 px-2 py-1 rounded-lg uppercase">Proposal</span>
                                @elseif($lead->source === 'ads_polo')
                                    <span class="text-[9px] font-black text-red-600 bg-red-50 px-2 py-1 rounded-lg uppercase">Ads Polo</span>
                                @elseif($lead->source === 'ads_kaos')
                                    <span class="text-[9px] font-black text-red-600 bg-red-50 px-2 py-1 rounded-lg uppercase">Ads Kaos</span>
                                @elseif($lead->source === 'contact_form_ads')
                                    <span class="text-[9px] font-black text-red-600 bg-red-50 px-2 py-1 rounded-lg uppercase">Contact Ads</span>
                                @elseif(str_contains($lead->source, 'warna_'))
                                    <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg uppercase">{{ str_replace('_', ' ', $lead->source) }}</span>
                                @elseif(str_contains($lead->source, 'size_chart_'))
                                    <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg uppercase">{{ str_replace('_', ' ', $lead->source) }}</span>
                                @else
                                    <span class="text-[9px] font-black text-red-600 bg-red-50 px-2 py-1 rounded-lg uppercase">Contact</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right">
                                <p class="text-xs text-slate-500">{{ $lead->created_at->format('d/m H:i') }}</p>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada data leads masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('visitorChart').getContext('2d');
        
        // Prepare data from PHP
        const trendData = @json($stats['weekly_trend']);
        const labels = Object.keys(trendData).map(date => {
            const d = new Date(date);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        });
        const values = Object.values(trendData);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pengunjung Unik',
                    data: values,
                    borderColor: '#ff1f1f',
                    backgroundColor: 'rgba(255, 31, 31, 0.05)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ff1f1f',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1e293b',
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 12 },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(0,0,0,0.02)',
                            drawBorder: false
                        },
                        ticks: {
                            stepSize: 1,
                            font: { size: 10 }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { size: 10 }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    });
</script>
@endpush
