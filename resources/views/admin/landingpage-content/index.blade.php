@extends('layout.admin')

@section('title', 'Konten Landing Page ' . ucfirst($type))
@section('header', 'Manajemen Konten Landing Page: ' . ucfirst($type))

@section('content')

{{-- Type Selector (Kaos / Polo) --}}
<div class="flex items-center justify-between mb-8">
    <div class="flex gap-3">
        <a href="{{ route('admin.landing-page.edit', 'kaos') }}" 
           class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm flex items-center gap-2 {{ $type == 'kaos' ? 'bg-zipzap-red text-white' : 'bg-white text-slate-500 hover:text-slate-900 border border-slate-200' }}">
           👕 Landing Kaos
        </a>
        <a href="{{ route('admin.landing-page.edit', 'polo') }}" 
           class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm flex items-center gap-2 {{ $type == 'polo' ? 'bg-zipzap-red text-white' : 'bg-white text-slate-500 hover:text-slate-900 border border-slate-200' }}">
           👕 Landing Polo
        </a>
    </div>
    
    <a href="{{ $type == 'kaos' ? url('/konveksi-kaos-jakarta') : url('/konveksi-polo-jakarta') }}" target="_blank" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors flex items-center gap-2">
        Lihat Preview
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
    </a>
</div>

<form action="{{ route('admin.landing-page.update', $type) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div x-data="{ activeTab: 'hero' }" class="flex flex-col md:flex-row gap-8">
        
        {{-- Sidebar Tabs --}}
        <div class="shrink-0" style="width: 280px; min-width: 280px;">
            <div class="bg-white rounded-2xl border border-slate-100 p-2 shadow-sm sticky top-24 flex flex-col gap-1">
                @php
                    $tabs = [
                        'hero' => ['icon' => 'M4 6h16M4 12h16M4 18h16', 'label' => 'Beranda (Hero)'],
                        'about' => ['icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Tentang Kami'],
                        'trusted_by' => ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Klien (Trusted By)'],
                        'features' => ['icon' => 'M5 13l4 4L19 7', 'label' => 'Keunggulan'],
                        'solusi' => ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Solusi Produksi'],
                        'portfolio' => ['icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Hasil Produksi'],
                        'pricing' => ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Pilihan Harga'],
                        'testimonial' => ['icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z', 'label' => 'Testimoni'],
                        'faq' => ['icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'FAQ'],
                    ];
                @endphp

                @foreach($tabs as $key => $tab)
                <button type="button" @click="activeTab = '{{ $key }}'" 
                    :class="activeTab === '{{ $key }}' ? 'bg-slate-100 text-zipzap-red font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all text-left">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"/></svg>
                    {{ $tab['label'] }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Content Area --}}
        <div class="flex-1">
            
            {{-- 1. HERO SECTION --}}
            <div x-show="activeTab === 'hero'" class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm" style="display: block !important;">
                <h2 class="text-xl font-black text-slate-900 mb-6">Beranda (Hero)</h2>
                
                <div class="space-y-5">
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Teks Badge (Contoh: Vendor Seragam Perusahaan)</label>
                        <input type="text" name="hero[badge]" value="{{ $contents['hero']['badge'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Judul Utama (Gunakan tag &lt;br&gt; untuk enter, dan &lt;span class="text-zipzap-red"&gt; untuk warna merah)</label>
                        <textarea name="hero[title]" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">{{ $contents['hero']['title'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Sub-judul (Deskripsi singkat)</label>
                        <textarea name="hero[subtitle]" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">{{ $contents['hero']['subtitle'] ?? '' }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-slate-700 block mb-1.5">Teks Tombol CTA</label>
                            <input type="text" name="hero[cta_text]" value="{{ $contents['hero']['cta_text'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-700 block mb-1.5">Link Tombol CTA (contoh: #contact)</label>
                            <input type="text" name="hero[cta_link]" value="{{ $contents['hero']['cta_link'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Gambar Hero Utama</label>
                        @if(isset($contents['hero']['image']))
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $contents['hero']['image']) }}" class="h-32 rounded-xl object-cover border border-slate-200">
                                <input type="hidden" name="hero[image_old]" value="{{ $contents['hero']['image'] }}">
                            </div>
                        @endif
                        <input type="file" name="hero[image]" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-zipzap-red hover:file:bg-red-100">
                    </div>
                </div>
            </div>

            {{-- 2. ABOUT US --}}
            <div x-show="activeTab === 'about'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Tentang Kami</h2>
                <div class="space-y-5">
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Badge (Contoh: Tentang Kami)</label>
                        <input type="text" name="about[badge]" value="{{ $contents['about']['badge'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Judul (Gunakan &lt;span class="text-zipzap-red italic"&gt; untuk style)</label>
                        <input type="text" name="about[title]" value="{{ $contents['about']['title'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Deskripsi Perusahaan</label>
                        <textarea name="about[description]" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">{{ $contents['about']['description'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Teks Badge Floating (Pengalaman)</label>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="text" name="about[experience_number]" placeholder="Angka (cth: 13+)" value="{{ $contents['about']['experience_number'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                            <input type="text" name="about[experience_unit]" placeholder="Satuan (cth: Tahun)" value="{{ $contents['about']['experience_unit'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                            <input type="text" name="about[experience_text]" placeholder="Teks bawah" value="{{ $contents['about']['experience_text'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-red-100 focus:border-red-400">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Gambar About</label>
                        @if(isset($contents['about']['image']))
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $contents['about']['image']) }}" class="h-32 rounded-xl object-cover border border-slate-200">
                                <input type="hidden" name="about[image_old]" value="{{ $contents['about']['image'] }}">
                            </div>
                        @endif
                        <input type="file" name="about[image]" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-zipzap-red">
                    </div>

                    {{-- Repeater 4 Poin Proses --}}
                    <div class="pt-6 border-t border-slate-100" x-data="{ items: {{ Js::from($contents['about']['processes'] ?? ['Cutting (Potong)', 'Printing (Sablon/Bordir)', 'Sewing (Jahit)', 'Finishing (QC/Packing)']) }} }">
                        <label class="text-xs font-bold text-slate-700 block mb-3">Daftar 4 Poin Proses</label>
                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex gap-2 mb-2">
                                <input type="text" x-model="items[index]" :name="'about[processes]['+index+']'" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                                <button type="button" @click="items.splice(index, 1)" class="p-2.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="items.push('')" class="mt-2 text-xs font-bold text-zipzap-red hover:text-red-700 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah Proses
                        </button>
                    </div>
                </div>
            </div>

            {{-- 3. TRUSTED BY (Client Logos) --}}
            <div x-show="activeTab === 'trusted_by'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-black text-slate-900">Klien (Trusted By)</h2>
                </div>
                <div class="bg-blue-50 text-blue-700 text-xs p-4 rounded-xl mb-6">
                    <strong>Tips:</strong> Upload logo dengan background transparan (PNG) atau hitam putih untuk hasil terbaik di *marquee* / slider klien.
                </div>
                <div x-data="{ items: {{ Js::from($contents['trusted_by'] ?? [[]]) }} }">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl mb-4 relative group">
                            <div class="flex-1 space-y-3">
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Nama Klien / Perusahaan (Alt Text)</label>
                                    <input type="text" :name="'trusted_by['+index+'][name]'" x-model="item.name" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Upload Logo</label>
                                    
                                    <template x-if="item.image">
                                        <div class="mb-2">
                                            <img :src="'/storage/' + item.image" class="h-12 object-contain border border-slate-200 bg-white p-1 rounded-lg">
                                            <input type="hidden" :name="'trusted_by['+index+'][image_old]'" :value="item.image">
                                        </div>
                                    </template>
                                    <input type="file" :name="'trusted_by['+index+'][image]'" class="w-full text-xs">
                                </div>
                            </div>
                            <button type="button" @click="items.splice(index, 1)" class="w-8 h-8 rounded-full bg-white border border-red-200 text-red-500 flex items-center justify-center hover:bg-red-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="items.push({})" class="w-full py-3 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 font-bold text-sm hover:border-zipzap-red hover:text-zipzap-red transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Logo Klien
                    </button>
                </div>
            </div>

            {{-- 4. KEUNGGULAN --}}
            <div x-show="activeTab === 'features'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Keunggulan Zipzap</h2>
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Teks Badge</label>
                        <input type="text" name="features[badge]" value="{{ $contents['features']['badge'] ?? 'Our Guarantees' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Judul</label>
                        <input type="text" name="features[title]" value="{{ $contents['features']['title'] ?? 'Mengapa Harus <span class=\'text-zipzap-red italic\'>Zipzap?</span>' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                {{-- Repeater Keunggulan --}}
                <div x-data="{ items: {{ Js::from($contents['features']['list'] ?? [[]]) }} }">
                    <label class="text-xs font-bold text-slate-700 block mb-3">Daftar Poin Keunggulan</label>
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl mb-4 relative">
                            <button type="button" @click="items.splice(index, 1)" class="absolute top-4 right-4 text-red-500 hover:text-red-700">Hapus</button>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="space-y-3">
                                    <div>
                                        <label class="text-xs font-bold text-slate-700 block mb-1">Judul Poin (Bisa pakai &lt;br&gt;)</label>
                                        <input type="text" :name="'features[list]['+index+'][title]'" x-model="item.title" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-slate-700 block mb-1">Deskripsi Poin (Bisa styling HTML span/b)</label>
                                        <textarea :name="'features[list]['+index+'][desc]'" x-model="item.desc" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></textarea>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Gambar Icon (Upload)</label>
                                    <template x-if="item.image">
                                        <div class="mb-2">
                                            <img :src="'/storage/' + item.image" class="h-16 object-contain">
                                            <input type="hidden" :name="'features[list]['+index+'][image_old]'" :value="item.image">
                                        </div>
                                    </template>
                                    <input type="file" :name="'features[list]['+index+'][image]'" class="w-full text-xs">
                                </div>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="items.push({})" class="w-full py-3 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 font-bold text-sm hover:border-zipzap-red hover:text-zipzap-red transition-colors flex items-center justify-center gap-2">
                        Tambah Poin Keunggulan
                    </button>
                </div>
            </div>

            {{-- 5. SOLUSI PRODUKSI --}}
            <div x-show="activeTab === 'solusi'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Solusi Produksi (Masalah vs Solusi)</h2>
                
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Teks Badge</label>
                        <input type="text" name="solusi[badge]" value="{{ $contents['solusi']['badge'] ?? 'Solusi Produksi' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Judul Utama</label>
                        <input type="text" name="solusi[title]" value="{{ $contents['solusi']['title'] ?? 'Hasilkan Seragam Premium <span class=\'text-zipzap-red italic\'>Tanpa Drama</span>' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                {{-- Repeater Masalah --}}
                <div x-data="{ problems: {{ Js::from($contents['solusi']['problems'] ?? [[]]) }} }" class="mb-10">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Kolom Masalah (Kiri)</h3>
                    <div>
                        <input type="text" name="solusi[problems_title]" value="{{ $contents['solusi']['problems_title'] ?? 'Pernah Ngalamin Bikin Seragam Tapi Hasilnya...' }}" placeholder="Judul Kolom Kiri" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm mb-4 font-bold">
                    </div>
                    <template x-for="(item, index) in problems" :key="index">
                        <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl mb-4 relative">
                            <button type="button" @click="problems.splice(index, 1)" class="absolute top-4 right-4 text-red-500 hover:text-red-700">Hapus</button>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="space-y-3">
                                    <div><label class="text-xs font-bold text-slate-700 block mb-1">Judul Poin</label><input type="text" :name="'solusi[problems]['+index+'][title]'" x-model="item.title" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                                    <div><label class="text-xs font-bold text-slate-700 block mb-1">Deskripsi Poin</label><textarea :name="'solusi[problems]['+index+'][desc]'" x-model="item.desc" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></textarea></div>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Paste Kode SVG (Icon)</label>
                                    <textarea :name="'solusi[problems]['+index+'][icon_svg]'" x-model="item.icon_svg" rows="4" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm font-mono text-[10px]" placeholder="<svg>...</svg>"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="problems.push({})" class="w-full py-2 border-2 border-dashed border-slate-300 rounded-xl text-slate-500 font-bold text-sm hover:border-slate-800">Tambah Poin Masalah</button>
                </div>

                {{-- Repeater Solusi --}}
                <div x-data="{ solutions: {{ Js::from($contents['solusi']['solutions'] ?? [[]]) }} }">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Kolom Solusi Zipzap (Kanan)</h3>
                    <div>
                        <input type="text" name="solusi[solutions_title]" value="{{ $contents['solusi']['solutions_title'] ?? 'Bersama Zipzap, Semua Jadi Terjamin:' }}" placeholder="Judul Kolom Kanan" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm mb-4 font-bold text-zipzap-green">
                    </div>
                    <template x-for="(item, index) in solutions" :key="index">
                        <div class="p-5 bg-green-50/50 border border-green-100 rounded-2xl mb-4 relative">
                            <button type="button" @click="solutions.splice(index, 1)" class="absolute top-4 right-4 text-red-500 hover:text-red-700">Hapus</button>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="space-y-3">
                                    <div><label class="text-xs font-bold text-slate-700 block mb-1">Judul Poin</label><input type="text" :name="'solusi[solutions]['+index+'][title]'" x-model="item.title" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                                    <div><label class="text-xs font-bold text-slate-700 block mb-1">Deskripsi Poin</label><textarea :name="'solusi[solutions]['+index+'][desc]'" x-model="item.desc" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></textarea></div>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Paste Kode SVG (Icon)</label>
                                    <textarea :name="'solusi[solutions]['+index+'][icon_svg]'" x-model="item.icon_svg" rows="4" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm font-mono text-[10px]" placeholder="<svg>...</svg>"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="solutions.push({})" class="w-full py-2 border-2 border-dashed border-green-300 rounded-xl text-green-600 font-bold text-sm hover:border-green-600">Tambah Poin Solusi</button>
                </div>
            </div>

            {{-- 6. PORTFOLIO --}}
            <div x-show="activeTab === 'portfolio'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Hasil Produksi (Portfolio)</h2>
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Judul Seksi</label>
                        <input type="text" name="portfolio[title]" value="{{ $contents['portfolio']['title'] ?? 'Kualitas Tanpa Kompromi' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <div x-data="{ items: {{ Js::from($contents['portfolio']['items'] ?? [[]]) }} }">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl mb-4 relative">
                            <div class="flex-1 space-y-3">
                                <div><label class="text-xs font-bold text-slate-700 block mb-1">Label Foto (cth: Seragam PT Telkom)</label><input type="text" :name="'portfolio[items]['+index+'][label]'" x-model="item.label" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Gambar (Upload)</label>
                                    <template x-if="item.image"><div class="mb-2"><img :src="'/storage/' + item.image" class="h-20 object-cover rounded-lg"><input type="hidden" :name="'portfolio[items]['+index+'][image_old]'" :value="item.image"></div></template>
                                    <input type="file" :name="'portfolio[items]['+index+'][image]'" class="w-full text-xs">
                                </div>
                            </div>
                            <button type="button" @click="items.splice(index, 1)" class="text-red-500 hover:bg-red-50 p-2 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                        </div>
                    </template>
                    <button type="button" @click="if(items.length < 6) items.push({}); else alert('Maksimal 6 Foto!')" class="w-full py-3 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 font-bold text-sm hover:border-zipzap-red hover:text-zipzap-red">
                        Tambah Foto (Maks 6)
                    </button>
                </div>
            </div>

            {{-- 7. PRICING --}}
            <div x-show="activeTab === 'pricing'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Pilihan Harga (Pricing)</h2>
                <div x-data="{ packages: {{ Js::from($contents['pricing']['packages'] ?? [['features' => ['']]]) }} }">
                    <template x-for="(pkg, pIndex) in packages" :key="pIndex">
                        <div class="p-6 bg-slate-50 border border-slate-200 rounded-3xl mb-6 relative">
                            <button type="button" @click="packages.splice(pIndex, 1)" class="absolute top-6 right-6 text-red-500 font-bold text-xs bg-red-50 px-3 py-1 rounded-lg">Hapus Paket</button>
                            
                            <div class="grid md:grid-cols-2 gap-6 mb-6 border-b border-slate-200 pb-6">
                                <div><label class="text-xs font-bold text-slate-700 block mb-1">Nama Paket (cth: Cotton Combed 30s)</label><input type="text" :name="'pricing[packages]['+pIndex+'][name]'" x-model="pkg.name" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                                <div><label class="text-xs font-bold text-slate-700 block mb-1">Harga (cth: 59.000)</label><input type="text" :name="'pricing[packages]['+pIndex+'][price]'" x-model="pkg.price" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm font-bold text-zipzap-red"></div>
                                <div class="md:col-span-2"><label class="text-xs font-bold text-slate-700 block mb-1">Note (Opsional, cth: Min. Order 50 Pcs)</label><input type="text" :name="'pricing[packages]['+pIndex+'][note]'" x-model="pkg.note" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                            </div>

                            {{-- Repeater Features --}}
                            <div>
                                <label class="text-xs font-bold text-slate-700 block mb-2">Daftar Fitur/Spek</label>
                                <template x-for="(feat, fIndex) in pkg.features" :key="fIndex">
                                    <div class="flex gap-2 mb-2">
                                        <input type="text" :name="'pricing[packages]['+pIndex+'][features]['+fIndex+']'" x-model="pkg.features[fIndex]" class="flex-1 px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Contoh: Gratis Sablon 2 Warna">
                                        <button type="button" @click="pkg.features.splice(fIndex, 1)" class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-500 shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                    </div>
                                </template>
                                <button type="button" @click="if(!pkg.features) pkg.features = []; pkg.features.push('')" class="mt-2 text-xs font-bold text-zipzap-red">
                                    + Tambah Fitur
                                </button>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="packages.push({features: ['']})" class="w-full py-3 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 font-bold text-sm hover:border-zipzap-red hover:text-zipzap-red">
                        Tambah Paket Harga Baru
                    </button>
                </div>
            </div>

            {{-- 8. TESTIMONIAL --}}
            <div x-show="activeTab === 'testimonial'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Testimoni & Klien</h2>
                <div x-data="{ items: {{ Js::from($contents['testimonial']['items'] ?? [[]]) }} }">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl mb-4 relative">
                            <button type="button" @click="items.splice(index, 1)" class="absolute top-4 right-4 text-red-500 hover:text-red-700">Hapus</button>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="space-y-3">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div><label class="text-xs font-bold text-slate-700 block mb-1">Nama Klien</label><input type="text" :name="'testimonial[items]['+index+'][name]'" x-model="item.name" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                                        <div><label class="text-xs font-bold text-slate-700 block mb-1">Instansi/Jabatan</label><input type="text" :name="'testimonial[items]['+index+'][role]'" x-model="item.role" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></div>
                                    </div>
                                    <div><label class="text-xs font-bold text-slate-700 block mb-1">Teks Testimoni (Quote)</label><textarea :name="'testimonial[items]['+index+'][quote]'" x-model="item.quote" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm"></textarea></div>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-700 block mb-1">Foto Klien (Upload)</label>
                                    <template x-if="item.image">
                                        <div class="mb-2"><img :src="'/storage/' + item.image" class="h-16 w-16 object-cover rounded-full border-2 border-white shadow-sm"><input type="hidden" :name="'testimonial[items]['+index+'][image_old]'" :value="item.image"></div>
                                    </template>
                                    <input type="file" :name="'testimonial[items]['+index+'][image]'" class="w-full text-xs">
                                </div>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="items.push({})" class="w-full py-3 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 font-bold text-sm hover:border-zipzap-red hover:text-zipzap-red">
                        Tambah Testimoni
                    </button>
                </div>
            </div>

            {{-- 9. FAQ --}}
            <div x-show="activeTab === 'faq'" x-cloak class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h2 class="text-xl font-black text-slate-900 mb-6">Frequently Asked Questions (FAQ)</h2>
                <div x-data="{ faqs: {{ Js::from($contents['faq']['items'] ?? [[]]) }} }">
                    <template x-for="(faq, index) in faqs" :key="index">
                        <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl mb-4 relative flex gap-4">
                            <div class="flex-1 space-y-3">
                                <div><label class="text-xs font-bold text-slate-700 block mb-1">Pertanyaan</label><input type="text" :name="'faq[items]['+index+'][q]'" x-model="faq.q" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm font-bold text-slate-900"></div>
                                <div><label class="text-xs font-bold text-slate-700 block mb-1">Jawaban</label><textarea :name="'faq[items]['+index+'][a]'" x-model="faq.a" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-600"></textarea></div>
                            </div>
                            <button type="button" @click="faqs.splice(index, 1)" class="w-10 h-10 shrink-0 bg-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="faqs.push({})" class="w-full py-3 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 font-bold text-sm hover:border-zipzap-red hover:text-zipzap-red">
                        Tambah Pertanyaan (FAQ)
                    </button>
                </div>
            </div>

            {{-- Submit Button (Sticky Bottom) --}}
            <div class="mt-8 bg-slate-900 p-6 rounded-[2rem] flex items-center justify-between sticky bottom-4 z-50 shadow-2xl">
                <div>
                    <p class="text-white font-bold">Simpan Perubahan?</p>
                    <p class="text-slate-400 text-xs mt-1">Pastikan data yang diisi sudah sesuai sebelum menekan tombol simpan.</p>
                </div>
                <button type="submit" class="px-8 py-3.5 bg-zipzap-red hover:bg-red-600 text-white font-black text-sm uppercase tracking-widest rounded-xl transition-all shadow-lg hover:shadow-red-500/30 hover:-translate-y-1">
                    💾 Simpan Semua Data
                </button>
            </div>

        </div>
    </div>
</form>

@endsection
