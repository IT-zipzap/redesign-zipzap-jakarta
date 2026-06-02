@extends('layout.admin')

@section('title', 'SEO & Tracking')
@section('header', 'SEO & Tracking Manager')

@section('content')
    <div x-data="{ activeTab: 'meta' }">

        {{-- Tab Navigation --}}
        <div class="flex gap-1 p-1 bg-slate-100 rounded-2xl w-fit mb-8">
            <button @click="activeTab = 'meta'"
                :class="activeTab === 'meta' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Meta Tags Per Halaman
            </button>
            <button @click="activeTab = 'tracking'"
                :class="activeTab === 'tracking' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Google Tag / Tracking
            </button>
        </div>

        <form action="{{ route('admin.seo.update') }}" method="POST">
            @csrf

            {{-- ========================= TAB 1: META TAGS ========================= --}}
            <div x-show="activeTab === 'meta'" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">

                <p class="text-sm text-slate-500 mb-6">Atur SEO Title dan Meta Description untuk setiap halaman website.
                    <strong class="text-slate-700">Title max 60 karakter</strong>, <strong
                        class="text-slate-700">Description max 160 karakter</strong>.
                </p>

                <div class="space-y-6">

                    @php
                        $pages = [
                            ['key' => 'home', 'label' => '🏠 Beranda', 'url' => '/', 'layout' => 'Website Utama'],
                            [
                                'key' => 'about',
                                'label' => '📖 About Us',
                                'url' => '/about-us',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'blog',
                                'label' => '📝 Blog (Daftar)',
                                'url' => '/blog',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'career',
                                'label' => '💼 Karir (Daftar)',
                                'url' => '/career',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'career_detail',
                                'label' => '💼 Karir (Detail Fallback)',
                                'url' => '/career/posisi',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'product_kaos',
                                'label' => '👕 Produk - Kaos',
                                'url' => '/kaos',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'product_polo',
                                'label' => '👕 Produk - Polo Shirt',
                                'url' => '/polo-shirt',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'polo_detail',
                                'label' => '👕 Produk Detail - Polo',
                                'url' => '/polo-shirt/detail',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'product_kemeja',
                                'label' => '👔 Produk - Kemeja',
                                'url' => '/kemeja',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'kemeja_detail',
                                'label' => '👔 Produk Detail - Kemeja',
                                'url' => '/kemeja/detail',
                                'layout' => 'Website Utama',
                            ],
                            [
                                'key' => 'landing_kaos',
                                'label' => '🎯 Landing Page - Kaos',
                                'url' => '/konveksi-kaos-jakarta',
                                'layout' => 'Landing Page',
                            ],
                            [
                                'key' => 'landing_polo',
                                'label' => '🎯 Landing Page - Polo',
                                'url' => '/konveksi-polo-jakarta',
                                'layout' => 'Landing Page',
                            ],
                        ];
                    @endphp

                    @foreach ($pages as $page)
                        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm" x-data="{
                            title: '{{ addslashes($settings['seo_' . $page['key'] . '_title'] ?? '') }}',
                            desc: '{{ addslashes($settings['seo_' . $page['key'] . '_description'] ?? '') }}'
                        }">
                            <div class="flex items-start justify-between mb-5">
                                <div>
                                    <h3 class="font-black text-slate-900 text-sm">{{ $page['label'] }}</h3>
                                    <div class="flex items-center gap-3 mt-1">
                                        <a href="{{ $page['url'] }}" target="_blank"
                                            class="text-xs text-slate-400 hover:text-zipzap-red transition-colors font-mono">{{ $page['url'] }}
                                            ↗</a>
                                        <span
                                            class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $page['layout'] === 'Landing Page' ? 'bg-purple-50 text-purple-600' : 'bg-blue-50 text-blue-600' }}">{{ $page['layout'] }}</span>
                                    </div>
                                </div>

                                {{-- Google SERP Preview --}}
                                <div
                                    class="hidden lg:block bg-slate-50 border border-slate-200 rounded-xl p-4 max-w-xs text-left">
                                    <p class="text-[10px] font-bold text-slate-400 mb-1.5 uppercase tracking-widest">Preview
                                        Google</p>
                                    <p class="text-[13px] text-blue-700 font-medium leading-snug truncate"
                                        x-text="title || '(Kosong)'"></p>
                                    <p class="text-[11px] text-green-700 mt-0.5 font-mono">
                                        konveksijakarta.co.id{{ $page['url'] }}</p>
                                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2 leading-relaxed"
                                        x-text="desc || '(Kosong)'"></p>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4">
                                {{-- SEO Title --}}
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label class="text-xs font-bold text-slate-700">Meta Title</label>
                                        <span class="text-[10px] font-bold"
                                            :class="title.length > 60 ? 'text-red-500' : 'text-slate-400'">
                                            <span x-text="title.length"></span>/60
                                        </span>
                                    </div>
                                    <input type="text" name="seo_{{ $page['key'] }}_title" x-model="title"
                                        value="{{ $settings['seo_' . $page['key'] . '_title'] ?? '' }}"
                                        placeholder="Contoh: Konveksi Kaos Custom Jakarta - Zipzap"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-zipzap-red/30 focus:border-zipzap-red transition-all"
                                        :class="title.length > 60 ? 'border-red-300 bg-red-50' : ''">
                                </div>

                                {{-- Meta Description --}}
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label class="text-xs font-bold text-slate-700">Meta Description</label>
                                        <span class="text-[10px] font-bold"
                                            :class="desc.length > 160 ? 'text-red-500' : 'text-slate-400'">
                                            <span x-text="desc.length"></span>/160
                                        </span>
                                    </div>
                                    <textarea name="seo_{{ $page['key'] }}_description" x-model="desc" rows="2"
                                        placeholder="Deskripsi singkat halaman ini untuk mesin pencari..."
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-zipzap-red/30 focus:border-zipzap-red transition-all resize-none"
                                        :class="desc.length > 160 ? 'border-red-300 bg-red-50' : ''">{{ $settings['seo_' . $page['key'] . '_description'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- ========================= TAB 2: TRACKING ========================= --}}
            <div x-show="activeTab === 'tracking'" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                style="display: none;">

                <p class="text-sm text-slate-500 mb-6">Atur Google Tag (gtag.js / GA4) untuk masing-masing tampilan website.
                    ID dipisah agar data analitik tidak tercampur.</p>

                <div class="grid md:grid-cols-2 gap-6">

                    {{-- GTM Frontend --}}
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-slate-900 text-sm">Google Tag — Website Utama</h3>
                                <p class="text-xs text-slate-400">Berlaku untuk semua halaman website utama</p>
                            </div>
                        </div>

                        <div class="bg-blue-50 rounded-xl p-3 mb-4 text-xs text-blue-700 font-medium">
                            <p class="font-bold mb-1">Halaman yang tercover:</p>
                            <p class="text-blue-600">Beranda, About, Blog, Karir, Produk (Kaos/Polo/Kemeja)</p>
                        </div>

                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Google Tag ID (Measurement ID)</label>
                        <input type="text" name="gtm_id_frontend" value="{{ $settings['gtm_id_frontend'] ?? '' }}"
                            placeholder="Contoh: G-XXXXXXXXXX"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all">
                        <p class="text-[10px] text-slate-400 mt-2">Format: <span
                                class="font-mono font-bold">G-XXXXXXXXXX</span> (GA4) atau <span
                                class="font-mono font-bold">GTM-XXXXXXX</span> (Google Tag Manager)</p>
                    </div>

                    {{-- GTM Landing Kaos --}}
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-slate-900 text-sm">Google Tag — Landing Kaos</h3>
                                <p class="text-xs text-slate-400">Khusus landing page kampanye iklan</p>
                            </div>
                        </div>

                        <div class="bg-purple-50 rounded-xl p-3 mb-4 text-xs text-purple-700 font-medium">
                            <p class="font-bold mb-1">Halaman yang tercover:</p>
                            <p class="text-purple-600">/konveksi-kaos-jakarta</p>
                        </div>

                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Google Tag ID (Measurement ID)</label>
                        <input type="text" name="gtm_id_landing_kaos"
                            value="{{ $settings['gtm_id_landing_kaos'] ?? '' }}" placeholder="Contoh: G-XXXXXXXXXX"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-purple-300 focus:border-purple-400 transition-all">
                        <p class="text-[10px] text-slate-400 mt-2">Format: <span
                                class="font-mono font-bold">G-XXXXXXXXXX</span> (GA4) atau <span
                                class="font-mono font-bold">GTM-XXXXXXX</span> (Google Tag Manager)</p>
                    </div>

                    {{-- GTM Landing Polo --}}
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-rose-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-slate-900 text-sm">Google Tag — Landing Polo</h3>
                                <p class="text-xs text-slate-400">Khusus landing page kampanye iklan</p>
                            </div>
                        </div>

                        <div class="bg-rose-50 rounded-xl p-3 mb-4 text-xs text-rose-700 font-medium">
                            <p class="font-bold mb-1">Halaman yang tercover:</p>
                            <p class="text-rose-600">/konveksi-polo-jakarta</p>
                        </div>

                        <label class="text-xs font-bold text-slate-700 block mb-1.5">Google Tag ID (Measurement ID)</label>
                        <input type="text" name="gtm_id_landing_polo"
                            value="{{ $settings['gtm_id_landing_polo'] ?? '' }}" placeholder="Contoh: G-XXXXXXXXXX"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-rose-300 focus:border-rose-400 transition-all">
                        <p class="text-[10px] text-slate-400 mt-2">Format: <span
                                class="font-mono font-bold">G-XXXXXXXXXX</span> (GA4) atau <span
                                class="font-mono font-bold">GTM-XXXXXXX</span> (Google Tag Manager)</p>
                    </div>

                </div>

                {{-- Info box --}}
                <div class="mt-6 bg-amber-50 border border-amber-200 rounded-2xl p-5 flex gap-4">
                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-bold text-amber-800">Cara mendapatkan Google Tag ID</p>
                        <p class="text-xs text-amber-700 mt-1">Buka <strong>Google Analytics</strong> → Pilih Property →
                            <strong>Admin</strong> → <strong>Data Streams</strong> → Klik stream website → Salin
                            <strong>Measurement ID</strong> (format G-XXXXXXXXXX).
                        </p>
                    </div>
                </div>

            </div>

            {{-- Submit Button --}}
            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="flex items-center gap-2 bg-zipzap-red text-white px-8 py-3 rounded-xl font-black text-sm hover:bg-red-700 transition-all shadow-lg shadow-red-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Pengaturan SEO
                </button>
            </div>

        </form>
    </div>
@endsection
