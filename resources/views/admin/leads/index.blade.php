@extends('layout.admin')

@section('title', 'Data Leads')
@section('header', 'Data Leads')

@section('content')
<div x-data="{ filter: 'all' }">
    <!-- Search -->
    <form method="GET" action="{{ route('admin.leads.index') }}" class="mb-4">
        <div class="relative max-w-md">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, instansi, WA, atau email..."
                class="w-full bg-white border border-slate-200 rounded-2xl pl-11 pr-4 py-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red focus:border-transparent outline-none transition-all">
        </div>
    </form>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap gap-2 mb-6 bg-white p-2 rounded-2xl border border-slate-100 w-fit">
        <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            Semua <span class="ml-1 opacity-60">({{ $leads->total() }})</span>
        </button>
        <button @click="filter = 'company_profile'" :class="filter === 'company_profile' ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            Company Profile <span class="ml-1 opacity-60">({{ $leads->where('source', 'company_profile')->count() }})</span>
        </button>
        <button @click="filter = 'proposal'" :class="filter === 'proposal' ? 'bg-purple-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            Proposal <span class="ml-1 opacity-60">({{ $leads->where('source', 'proposal')->count() }})</span>
        </button>
        <button @click="filter = 'contact_form'" :class="filter === 'contact_form' ? 'bg-red-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            Contact Form <span class="ml-1 opacity-60">({{ $leads->where('source', 'contact_form')->count() }})</span>
        </button>
        <button @click="filter = 'ads_kaos'" :class="filter === 'ads_kaos' ? 'bg-red-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            Ads Kaos <span class="ml-1 opacity-60">({{ $leads->where('source', 'ads_kaos')->count() }})</span>
        </button>
        <button @click="filter = 'ads_polo'" :class="filter === 'ads_polo' ? 'bg-red-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            Ads Polo <span class="ml-1 opacity-60">({{ $leads->where('source', 'ads_polo')->count() }})</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/80">
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">#</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Instansi</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">WhatsApp</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Sumber</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Detail</th>
                        <th class="text-left px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($leads as $lead)
                    <tr x-show="filter === 'all' || filter === '{{ $lead->source }}'" class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-xs font-bold text-slate-400">{{ $lead->id }}</td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-black text-slate-900">{{ $lead->name }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $lead->institution ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($lead->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', $lead->whatsapp) }}" target="_blank" class="text-sm text-green-600 font-bold hover:underline">{{ $lead->whatsapp }}</a>
                            @else
                            <span class="text-sm text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $lead->email ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($lead->source === 'company_profile')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600">Company Profile</span>
                            @elseif($lead->source === 'proposal')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-purple-50 text-purple-600">Proposal</span>
                            @elseif($lead->source === 'ads_polo')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Ads Polo</span>
                            @elseif($lead->source === 'ads_kaos')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Ads Kaos</span>
                            @elseif($lead->source === 'contact_form_ads')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Ads Form</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-zipzap-red">Contact Form</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($lead->metadata)
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="text-xs font-bold text-blue-600 hover:underline">Lihat Detail</button>
                                    <div x-show="open" x-cloak @click.away="open = false"
                                        class="absolute z-20 top-8 left-0 bg-white border border-slate-200 rounded-2xl shadow-xl p-4 w-64">
                                        @foreach($lead->metadata as $key => $val)
                                        <div class="mb-2 last:mb-0">
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ str_replace('_', ' ', $key) }}</p>
                                            <p class="text-sm text-slate-700 font-medium">{{ $val ?: '-' }}</p>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500 font-medium whitespace-nowrap">{{ $lead->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-16">
                            <div class="text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="font-bold">Belum ada data leads.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($leads->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $leads->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
