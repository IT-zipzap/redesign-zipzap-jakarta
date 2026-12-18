@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', 'Formulir Lamaran Pekerjaan | Recruitment Portal Zipzap Corporation')
@section('meta_description', 'Lengkapi data diri Anda untuk memulai proses rekrutmen di Zipzap Corporation.')

@push('meta')
@php
    $schemas = [
        [
            '@type' => 'WebPage',
            '@id' => url()->current() . '#webpage',
            'name' => 'Formulir Lamaran Pekerjaan | Recruitment Portal Zipzap Corporation',
            'description' => 'Lengkapi data diri Anda untuk memulai proses rekrutmen di Zipzap Corporation.',
            'url' => url()->current(),
            'isPartOf' => ['@id' => 'https://konveksijakarta.co.id/#website'],
        ],
    ];
    $breadcrumbs = [
        ['name' => 'Beranda', 'url' => url('/')],
        ['name' => 'Karir', 'url' => route('career.index')],
        ['name' => 'Formulir Lamaran', 'url' => url()->current()],
    ];
@endphp
@include('schemas.page', ['schemas' => $schemas, 'breadcrumbs' => $breadcrumbs])
@endpush

@section('content')
<div class="bg-gray-50 pt-24 pb-16 sm:pt-28 sm:pb-20">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- 1. WELCOME CARD --}}
        <div class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8 shadow-xs">
            <div class="grid grid-cols-1 items-center gap-6 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-brand-red">
                        RECRUITMENT PORTAL
                    </span>
                    <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900 leading-tight">
                        Selamat Datang di <span class="text-brand-red whitespace-nowrap">Zipzap Corporation.</span>
                    </h1>
                    <p class="mt-3 text-xs sm:text-sm leading-relaxed text-gray-600">
                        Zipzap Corporation adalah perusahaan manufaktur garment yang memproduksi kaos, poloshirt, seragam, jersey, dan custom apparel untuk kebutuhan perusahaan, komunitas, dan organisasi.
                    </p>
                    <p class="mt-4 inline-flex items-center gap-2 text-xs font-medium text-gray-500">
                        <i class="fa-solid fa-location-dot text-brand-red"></i>
                        Yogyakarta &middot; Jakarta, Indonesia
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <div id="karir-hero-slider" class="relative overflow-hidden rounded-2xl border border-gray-100 bg-gray-100 aspect-[16/10]">
                        <div id="karir-hero-track" class="flex h-full w-full transition-transform duration-700 ease-in-out">
                            <img width="1600" height="900" loading="lazy" src="{{ asset('assets/images/karir/kantor-pabrik-kaos-yogyakarta.webp') }}"
                                 alt="Kantor Pabrik Kaos Yogyakarta"
                                 class="h-full w-full shrink-0 object-cover"
                                 onerror="this.style.display='none'">
                            <img width="778" height="540" loading="lazy" src="{{ asset('assets/images/karir/pabrik-kaos-produksi-kaos-custom.webp') }}"
                                 alt="Pabrik Kaos Produksi Kaos Custom"
                                 class="h-full w-full shrink-0 object-cover"
                                 onerror="this.style.display='none'">
                            <img width="795" height="540" loading="lazy" src="{{ asset('assets/images/karir/pabrik-kaos-produksi-kaos-polo.webp') }}"
                                 alt="Pabrik Kaos Produksi Kaos Polo"
                                 class="h-full w-full shrink-0 object-cover"
                                 onerror="this.style.display='none'">
                        </div>
                        <div id="karir-hero-dots" class="absolute bottom-2.5 left-1/2 flex -translate-x-1/2 gap-1.5"></div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold mb-1">Mohon periksa kembali isian Anda:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 2. FORMULIR LAMARAN PEKERJAAN (5 LANGKAH) --}}
        <div x-data="{
                step: 1,
                stepTitles: ['Data Pribadi', 'Fasilitas Pribadi', 'Assessment', 'Pengalaman Kerja', 'Review & Submit'],
                sim_c: @js(old('sim_c', '')),
                kendaraan_pribadi: @js(old('kendaraan_pribadi', '')),
                laptop_pribadi: @js(old('laptop_pribadi', '')),
                agreed: false,
                showSuccessModal: @js(session('success') ? true : false),
                files: {
                    strength: { name: '', size: '' },
                    iq: { name: '', size: '' },
                    disc: { name: '', size: '' },
                    personality: { name: '', size: '' },
                    colorblind: { name: '', size: '' },
                    surat: { name: '', size: '' }
                },
                setFile(key, e) {
                    const f = e.target.files[0];
                    if (!f) return;
                    const kb = Math.round(f.size / 1024);
                    this.files[key] = { name: f.name, size: kb >= 1024 ? (f.size / (1024 * 1024)).toFixed(1) + ' MB' : kb + ' KB' };
                },
                clearFile(key, ref) {
                    this.files[key] = { name: '', size: '' };
                    if (ref) ref.value = '';
                }
             }"
             class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8 shadow-xs">

            <div class="border-b border-gray-100 pb-5">
                <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900">Formulir Lamaran Pekerjaan</h2>
                <p class="mt-1 text-xs sm:text-sm text-gray-500">Lengkapi data diri Anda untuk memulai proses rekrutmen.</p>
            </div>

            {{-- STEP HEADER & 5-SEGMENT PROGRESS BAR --}}
            <div class="mt-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm sm:text-base font-extrabold text-gray-900" x-text="stepTitles[step - 1]">Data Pribadi</h3>
                    <span class="text-xs font-medium text-gray-500">Langkah <span x-text="step">1</span> dari 5</span>
                </div>
                <div class="mt-3 grid grid-cols-5 gap-2">
                    <template x-for="i in 5" :key="i">
                        <div class="h-1 rounded-full transition-colors" :class="i <= step ? 'bg-brand-red' : 'bg-gray-200'"></div>
                    </template>
                </div>
            </div>

            <form action="{{ route('career.apply.submit') }}" method="POST" enctype="multipart/form-data" class="mt-6">
                @csrf

                {{-- LANGKAH 1: DATA PRIBADI --}}
                <div x-show="step === 1" class="space-y-4">
                    <div>
                        <label for="posisi" class="block text-xs font-bold text-gray-800 mb-1.5">
                            Posisi yang Dilamar <span class="text-brand-red">*</span>
                        </label>
                        <select id="posisi" name="posisi" required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                            <option value="">Pilih posisi</option>
                            @foreach($careers as $c)
                                <option value="{{ $c->title }}" {{ (old('posisi', $selectedPosition) === $c->title) ? 'selected' : '' }}>
                                    {{ $c->title }}
                                </option>
                            @endforeach
                            <option value="Posisi Lainnya" {{ old('posisi') === 'Posisi Lainnya' ? 'selected' : '' }}>Posisi Lainnya</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama_lengkap" class="block text-xs font-bold text-gray-800 mb-1.5">
                                Nama Lengkap <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                                   placeholder="Sesuai identitas"
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                        </div>
                        <div>
                            <label for="nama_panggilan" class="block text-xs font-bold text-gray-800 mb-1.5">
                                Nama Panggilan <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" id="nama_panggilan" name="nama_panggilan" value="{{ old('nama_panggilan') }}" required
                                   placeholder="Nama sehari-hari"
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="alamat_domisili" class="block text-xs font-bold text-gray-800 mb-1.5">
                            Alamat Domisili <span class="text-brand-red">*</span>
                        </label>
                        <textarea id="alamat_domisili" name="alamat_domisili" rows="3" required
                                  placeholder="Alamat lengkap saat ini"
                                  class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">{{ old('alamat_domisili') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="agama" class="text-xs font-bold text-gray-800">Agama</label>
                                <span class="text-[11px] text-gray-400">Opsional</span>
                            </div>
                            <select id="agama" name="agama"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                                <option value="">Pilih agama (opsional)</option>
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'] as $ag)
                                    <option value="{{ $ag }}" {{ old('agama') === $ag ? 'selected' : '' }}>{{ $ag }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="whatsapp" class="text-xs font-bold text-gray-800">
                                    Nomor WhatsApp <span class="text-brand-red">*</span>
                                </label>
                                <span class="text-[11px] text-gray-400">Contoh: 0812xxxxxx</span>
                            </div>
                            <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                                   placeholder="0812xxxxxx"
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="email" class="text-xs font-bold text-gray-800">
                                Alamat Email <span class="text-brand-red">*</span>
                            </label>
                            <span class="text-[11px] text-gray-400">Hanya dapat digunakan satu kali</span>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                    </div>
                </div>

                {{-- LANGKAH 2: FASILITAS PRIBADI --}}
                <div x-show="step === 2" x-cloak class="space-y-4">
                    <p class="text-xs sm:text-sm text-gray-500">
                        Informasi ini membantu tim HR memahami kesiapan Anda untuk mendukung mobilitas dan aktivitas kerja.
                    </p>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-gray-200 p-4">
                            <label class="block text-xs font-bold text-gray-800 mb-3">
                                Memiliki SIM C? <span class="text-brand-red">*</span>
                            </label>
                            <input type="hidden" name="sim_c" :value="sim_c">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="sim_c = 'Ya'"
                                        :class="sim_c === 'Ya' ? 'border-brand-red bg-red-50 text-brand-red font-bold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                                        class="rounded-xl border py-2.5 text-xs transition">Ya</button>
                                <button type="button" @click="sim_c = 'Tidak'"
                                        :class="sim_c === 'Tidak' ? 'border-brand-red bg-red-50 text-brand-red font-bold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                                        class="rounded-xl border py-2.5 text-xs transition">Tidak</button>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-200 p-4">
                            <label class="block text-xs font-bold text-gray-800 mb-3">
                                Memiliki kendaraan pribadi? <span class="text-brand-red">*</span>
                            </label>
                            <input type="hidden" name="kendaraan_pribadi" :value="kendaraan_pribadi">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="kendaraan_pribadi = 'Ya'"
                                        :class="kendaraan_pribadi === 'Ya' ? 'border-brand-red bg-red-50 text-brand-red font-bold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                                        class="rounded-xl border py-2.5 text-xs transition">Ya</button>
                                <button type="button" @click="kendaraan_pribadi = 'Tidak'"
                                        :class="kendaraan_pribadi === 'Tidak' ? 'border-brand-red bg-red-50 text-brand-red font-bold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                                        class="rounded-xl border py-2.5 text-xs transition">Tidak</button>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-200 p-4">
                            <label class="block text-xs font-bold text-gray-800 mb-3">
                                Memiliki laptop pribadi? <span class="text-brand-red">*</span>
                            </label>
                            <input type="hidden" name="laptop_pribadi" :value="laptop_pribadi">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="laptop_pribadi = 'Ya'"
                                        :class="laptop_pribadi === 'Ya' ? 'border-brand-red bg-red-50 text-brand-red font-bold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                                        class="rounded-xl border py-2.5 text-xs transition">Ya</button>
                                <button type="button" @click="laptop_pribadi = 'Tidak'"
                                        :class="laptop_pribadi === 'Tidak' ? 'border-brand-red bg-red-50 text-brand-red font-bold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                                        class="rounded-xl border py-2.5 text-xs transition">Tidak</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 3: ASSESSMENT --}}
                <div x-show="step === 3" x-cloak class="space-y-4">
                    <p class="text-xs sm:text-sm text-gray-500">
                        Kerjakan kelima tes berikut, lalu unggah hasilnya. Maksimal 10 MB per file. Ikuti format file yang diminta pada masing-masing tes.
                    </p>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        {{-- 1. Strength Typology Test --}}
                        <div class="flex flex-col justify-between rounded-2xl border border-gray-200 p-4 sm:p-5 space-y-3">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-sm font-extrabold text-gray-900">Strength Typology Test</h4>
                                    <a href="https://talentsmapping.id/strength-typology-test" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-bold text-gray-700 hover:border-brand-red hover:text-brand-red">
                                        Buka Tes <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">Kenali kekuatan dan tipologi Anda melalui tes Strength Typology (Talent Mapping) dari penyedia tes.</p>
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 text-[11px] text-gray-600">
                                    <span class="font-bold text-gray-800">Instruksi:</span> Buka tautan tes, kerjakan seluruh pertanyaan sesuai kondisi Anda, lalu unduh hasilnya dalam format PDF.
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-bold text-gray-800">Upload hasil Strength Typology Test <span class="text-brand-red">*</span></span>
                                    <span class="text-gray-400">PDF/JPG/PNG, maks 10 MB</span>
                                </div>
                                <label x-show="!files.strength.name" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/70 px-4 py-4 text-center transition hover:border-brand-red hover:bg-red-50/30">
                                    <i class="fa-solid fa-cloud-arrow-up text-brand-red text-base mb-1"></i>
                                    <span class="text-xs font-bold text-gray-700">Klik untuk memilih file</span>
                                    <span class="text-[10px] text-gray-400">File PDF, JPG, atau PNG</span>
                                    <input x-ref="input_strength" type="file" name="test_strength" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="setFile('strength', $event)">
                                </label>
                                <div x-show="files.strength.name" x-cloak class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 shadow-2xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-brand-red"><i class="fa-regular fa-file-lines"></i></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-gray-900" x-text="files.strength.name"></p>
                                            <p class="text-[10px] text-gray-400" x-text="files.strength.size"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0 ml-2">
                                        <button type="button" @click="$refs.input_strength.click()" class="text-xs font-bold text-brand-red hover:underline">Ganti</button>
                                        <button type="button" @click="clearFile('strength', $refs.input_strength)" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. IQ Test --}}
                        <div class="flex flex-col justify-between rounded-2xl border border-gray-200 p-4 sm:p-5 space-y-3">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-sm font-extrabold text-gray-900">IQ Test</h4>
                                    <a href="https://www.myiqtested.com/id/#take-the-test" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-bold text-gray-700 hover:border-brand-red hover:text-brand-red">
                                        Buka Tes <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">Ukur kemampuan kognitif dan penalaran logis Anda melalui tes IQ online.</p>
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 text-[11px] text-gray-600 space-y-0.5">
                                    <p class="font-bold text-gray-800">Instruksi:</p>
                                    <p>1. Buka link tes. 2. Isi tes hingga selesai. 3. Masukkan Nama. 4. Screen Shot. 5. Simpan hasil tes.</p>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-bold text-gray-800">Upload hasil IQ Test <span class="text-brand-red">*</span></span>
                                    <span class="text-gray-400">PDF/JPG/PNG, maks 10 MB</span>
                                </div>
                                <label x-show="!files.iq.name" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/70 px-4 py-4 text-center transition hover:border-brand-red hover:bg-red-50/30">
                                    <i class="fa-solid fa-cloud-arrow-up text-brand-red text-base mb-1"></i>
                                    <span class="text-xs font-bold text-gray-700">Klik untuk memilih file</span>
                                    <span class="text-[10px] text-gray-400">File PDF, JPG, atau PNG</span>
                                    <input x-ref="input_iq" type="file" name="test_iq" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="setFile('iq', $event)">
                                </label>
                                <div x-show="files.iq.name" x-cloak class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 shadow-2xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-brand-red"><i class="fa-regular fa-file-lines"></i></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-gray-900" x-text="files.iq.name"></p>
                                            <p class="text-[10px] text-gray-400" x-text="files.iq.size"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0 ml-2">
                                        <button type="button" @click="$refs.input_iq.click()" class="text-xs font-bold text-brand-red hover:underline">Ganti</button>
                                        <button type="button" @click="clearFile('iq', $refs.input_iq)" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. DISC Personality Test --}}
                        <div class="flex flex-col justify-between rounded-2xl border border-gray-200 p-4 sm:p-5 space-y-3">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-sm font-extrabold text-gray-900">DISC Personality Test</h4>
                                    <a href="https://zipzap.co.id/test-disc/" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-bold text-gray-700 hover:border-brand-red hover:text-brand-red">
                                        Buka Tes <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">Pahami gaya komunikasi dan cara kerja Anda melalui tes DISC yang disediakan Zipzap Corp.</p>
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 text-[11px] text-gray-600">
                                    <span class="font-bold text-gray-800">Instruksi:</span> Buka tautan tes DISC, selesaikan seluruh sesi, lalu unduh laporan hasil dalam format PDF.
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-bold text-gray-800">Upload hasil DISC Personality Test <span class="text-brand-red">*</span></span>
                                    <span class="text-gray-400">PDF/JPG/PNG, maks 10 MB</span>
                                </div>
                                <label x-show="!files.disc.name" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/70 px-4 py-4 text-center transition hover:border-brand-red hover:bg-red-50/30">
                                    <i class="fa-solid fa-cloud-arrow-up text-brand-red text-base mb-1"></i>
                                    <span class="text-xs font-bold text-gray-700">Klik untuk memilih file</span>
                                    <span class="text-[10px] text-gray-400">File PDF, JPG, atau PNG</span>
                                    <input x-ref="input_disc" type="file" name="test_disc" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="setFile('disc', $event)">
                                </label>
                                <div x-show="files.disc.name" x-cloak class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 shadow-2xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-brand-red"><i class="fa-regular fa-file-lines"></i></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-gray-900" x-text="files.disc.name"></p>
                                            <p class="text-[10px] text-gray-400" x-text="files.disc.size"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0 ml-2">
                                        <button type="button" @click="$refs.input_disc.click()" class="text-xs font-bold text-brand-red hover:underline">Ganti</button>
                                        <button type="button" @click="clearFile('disc', $refs.input_disc)" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 4. Personality Test --}}
                        <div class="flex flex-col justify-between rounded-2xl border border-gray-200 p-4 sm:p-5 space-y-3">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-sm font-extrabold text-gray-900">Personality Test</h4>
                                    <a href="https://www.16personalities.com/id/tes-kepribadian" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-bold text-gray-700 hover:border-brand-red hover:text-brand-red">
                                        Buka Tes <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">Kenali tipe kepribadian dan preferensi kerja Anda melalui tes 16Personalities.</p>
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 text-[11px] text-gray-600 space-y-0.5">
                                    <p class="font-bold text-gray-800">Instruksi:</p>
                                    <p>1. Buka link tes. 2. Kerjakan dengan jujur. 3. Lihat hasil tes. 4. Screenshot tipe kepribadian. 5. Simpan hasil tes.</p>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-bold text-gray-800">Upload hasil Personality Test <span class="text-brand-red">*</span></span>
                                    <span class="text-gray-400">PDF/JPG/PNG, maks 10 MB</span>
                                </div>
                                <label x-show="!files.personality.name" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/70 px-4 py-4 text-center transition hover:border-brand-red hover:bg-red-50/30">
                                    <i class="fa-solid fa-cloud-arrow-up text-brand-red text-base mb-1"></i>
                                    <span class="text-xs font-bold text-gray-700">Klik untuk memilih file</span>
                                    <span class="text-[10px] text-gray-400">File PDF, JPG, atau PNG</span>
                                    <input x-ref="input_personality" type="file" name="test_personality" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="setFile('personality', $event)">
                                </label>
                                <div x-show="files.personality.name" x-cloak class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 shadow-2xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-brand-red"><i class="fa-regular fa-file-lines"></i></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-gray-900" x-text="files.personality.name"></p>
                                            <p class="text-[10px] text-gray-400" x-text="files.personality.size"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0 ml-2">
                                        <button type="button" @click="$refs.input_personality.click()" class="text-xs font-bold text-brand-red hover:underline">Ganti</button>
                                        <button type="button" @click="clearFile('personality', $refs.input_personality)" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 5. Tes Buta Warna --}}
                        <div class="flex flex-col justify-between rounded-2xl border border-gray-200 p-4 sm:p-5 space-y-3">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-sm font-extrabold text-gray-900">Tes Buta Warna</h4>
                                    <a href="https://www.colorblindnesstest.org/id/tes-buta-warna/" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-bold text-gray-700 hover:border-brand-red hover:text-brand-red">
                                        Buka Tes <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">Periksa kemampuan Anda membedakan warna melalui tes buta warna online.</p>
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 text-[11px] text-gray-600 space-y-0.5">
                                    <p class="font-bold text-gray-800">Instruksi:</p>
                                    <p>1. Klik mulai tes. 2. Silahkan pilih sesuai soal. 3. Klik Buat Laporan. 4. Screenshot bagian bawah diagram dan keterangannya.</p>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-bold text-gray-800">Upload hasil Tes Buta Warna <span class="text-brand-red">*</span></span>
                                    <span class="text-gray-400">PDF/JPG/PNG, maks 10 MB</span>
                                </div>
                                <label x-show="!files.colorblind.name" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/70 px-4 py-4 text-center transition hover:border-brand-red hover:bg-red-50/30">
                                    <i class="fa-solid fa-cloud-arrow-up text-brand-red text-base mb-1"></i>
                                    <span class="text-xs font-bold text-gray-700">Klik untuk memilih file</span>
                                    <span class="text-[10px] text-gray-400">File PDF, JPG, atau PNG</span>
                                    <input x-ref="input_colorblind" type="file" name="test_colorblind" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="setFile('colorblind', $event)">
                                </label>
                                <div x-show="files.colorblind.name" x-cloak class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 shadow-2xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-brand-red"><i class="fa-regular fa-file-lines"></i></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-gray-900" x-text="files.colorblind.name"></p>
                                            <p class="text-[10px] text-gray-400" x-text="files.colorblind.size"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5 shrink-0 ml-2">
                                        <button type="button" @click="$refs.input_colorblind.click()" class="text-xs font-bold text-brand-red hover:underline">Ganti</button>
                                        <button type="button" @click="clearFile('colorblind', $refs.input_colorblind)" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 4: PENGALAMAN KERJA --}}
                <div x-show="step === 4" x-cloak class="space-y-4">
                    <div>
                        <label for="lama_pengalaman" class="block text-xs font-bold text-gray-800 mb-1.5">
                            Lama Pengalaman di Posisi yang Dilamar <span class="text-brand-red">*</span>
                        </label>
                        <select id="lama_pengalaman" name="lama_pengalaman" required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-brand-red focus:outline-none">
                            <option value="">Pilih lama pengalaman</option>
                            @foreach(['Belum Ada / Fresh Graduate', '< 1 Tahun', '1 - 2 Tahun', '2 - 5 Tahun', '> 5 Tahun'] as $exp)
                                <option value="{{ $exp }}" {{ old('lama_pengalaman') === $exp ? 'selected' : '' }}>{{ $exp }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-bold text-gray-800">Surat Pengalaman Kerja</label>
                            <span class="text-[11px] text-gray-400">Opsional, PDF maksimal 10 MB</span>
                        </div>
                        <label x-show="!files.surat.name" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-gray-50/70 px-4 py-8 text-center transition hover:border-brand-red hover:bg-red-50/30">
                            <i class="fa-solid fa-cloud-arrow-up text-brand-red text-lg mb-1.5"></i>
                            <span class="text-xs font-bold text-gray-800">Klik untuk memilih file</span>
                            <span class="text-[11px] text-gray-400 mt-0.5">Hanya file PDF</span>
                            <input x-ref="input_surat" type="file" name="surat_pengalaman" accept=".pdf" class="sr-only" @change="setFile('surat', $event)">
                        </label>
                        <div x-show="files.surat.name" x-cloak class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 shadow-2xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-brand-red"><i class="fa-regular fa-file-lines"></i></span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-gray-900" x-text="files.surat.name"></p>
                                    <p class="text-[10px] text-gray-400" x-text="files.surat.size"></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0 ml-2">
                                <button type="button" @click="$refs.input_surat.click()" class="text-xs font-bold text-brand-red hover:underline">Ganti</button>
                                <button type="button" @click="clearFile('surat', $refs.input_surat)" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xs"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-xs text-gray-500">
                        <i class="fa-solid fa-shield-halved text-brand-red"></i>
                        <span>Surat pengalaman bersifat opsional. Jika tidak tersedia, Anda tetap dapat melanjutkan proses lamaran.</span>
                    </div>
                </div>

                {{-- LANGKAH 5: REVIEW & SUBMIT --}}
                <div x-show="step === 5" x-cloak class="space-y-4">
                    <p class="text-xs sm:text-sm text-gray-500">
                        Periksa kembali data Anda sebelum mengirim lamaran. Pastikan seluruh informasi dan dokumen sudah benar.
                    </p>

                    <div class="rounded-2xl border border-gray-200 p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-extrabold text-gray-900">Data Pribadi</h4>
                            <button type="button" @click="step = 1" class="text-xs font-bold text-brand-red hover:underline">Ubah</button>
                        </div>
                        <p class="text-xs text-gray-500">Pastikan posisi, nama lengkap, nomor WhatsApp, email, dan alamat domisili sudah sesuai.</p>
                    </div>

                    <div class="rounded-2xl border border-gray-200 p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-extrabold text-gray-900">Fasilitas Pribadi</h4>
                            <button type="button" @click="step = 2" class="text-xs font-bold text-brand-red hover:underline">Ubah</button>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-xs">
                            <div><span class="block text-[10px] uppercase text-gray-400">SIM C</span><span class="font-bold text-gray-800" x-text="sim_c || '-'"></span></div>
                            <div><span class="block text-[10px] uppercase text-gray-400">Kendaraan Pribadi</span><span class="font-bold text-gray-800" x-text="kendaraan_pribadi || '-'"></span></div>
                            <div><span class="block text-[10px] uppercase text-gray-400">Laptop Pribadi</span><span class="font-bold text-gray-800" x-text="laptop_pribadi || '-'"></span></div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-gray-200 p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-extrabold text-gray-900">Assessment</h4>
                            <button type="button" @click="step = 3" class="text-xs font-bold text-brand-red hover:underline">Ubah</button>
                        </div>
                        <p class="text-xs text-gray-500">5 hasil tes assessment telah dilampirkan.</p>
                    </div>

                    <div class="rounded-2xl border border-gray-200 p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-extrabold text-gray-900">Pengalaman Kerja</h4>
                            <button type="button" @click="step = 4" class="text-xs font-bold text-brand-red hover:underline">Ubah</button>
                        </div>
                        <p class="text-xs text-gray-500">Lama pengalaman dan surat pengalaman kerja (opsional) telah dilengkapi.</p>
                    </div>

                    <label class="flex items-start gap-3 rounded-2xl border border-gray-200 p-4 cursor-pointer">
                        <input type="checkbox" x-model="agreed" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-brand-red focus:ring-brand-red">
                        <span class="text-xs leading-relaxed text-gray-600">
                            Saya menyetujui pemrosesan data pribadi dan dokumen yang saya unggah untuk keperluan screening rekrutmen Zipzap Corp. Saya telah membaca
                            <a href="{{ url('/privacy-policy') }}" class="font-semibold text-brand-red underline">Kebijakan Privasi</a>.
                        </span>
                    </label>
                </div>

                {{-- NAVIGATION BUTTONS --}}
                <div class="mt-8 flex items-center justify-between border-t border-gray-100 pt-5">
                    <button type="button"
                            @click="if (step > 1) step--"
                            :disabled="step === 1"
                            :class="step === 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-100'"
                            class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-bold text-gray-700 transition">
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                        Kembali
                    </button>

                    <button type="button"
                            x-show="step < 5"
                            @click="step++"
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-red px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-brand-darkRed">
                        Selanjutnya
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </button>

                    <button type="submit"
                            x-show="step === 5"
                            x-cloak
                            :disabled="!agreed"
                            :class="!agreed ? 'opacity-50 cursor-not-allowed' : 'hover:bg-brand-darkRed'"
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-red px-6 py-2.5 text-xs font-extrabold text-white shadow-sm transition">
                        <i class="fa-solid fa-paper-plane text-[11px]"></i>
                        Kirim Lamaran
                    </button>
                </div>
            </form>

            {{-- POPUP TERIMA KASIH --}}
            <div x-show="showSuccessModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
                <div @click.away="showSuccessModal = false"
                     class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-8 text-center shadow-2xl">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-circle-check text-3xl"></i>
                    </div>
                    <h3 class="mt-4 text-xl font-extrabold text-gray-900">Terima Kasih!</h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-gray-600">
                        Lamaran Anda telah berhasil kami terima. Untuk informasi selanjutnya akan kami hubungi melalui <strong>WhatsApp</strong> atau <strong>Email</strong> yang telah Anda daftarkan.
                    </p>
                    <div class="mt-6 flex flex-col sm:flex-row gap-2.5 justify-center">
                        <a href="{{ route('career.index') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-brand-red px-6 py-2.5 text-xs font-extrabold text-white shadow-sm hover:bg-brand-darkRed transition">
                            Kembali ke Halaman Karir
                        </a>
                        <button type="button" @click="showSuccessModal = false"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-50 transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center text-[11px] text-gray-400">
            <i class="fa-regular fa-file-lines mr-1"></i>
            Dokumen disimpan secara privat dan hanya dapat diakses oleh tim HR yang berwenang. Baca
            <a href="{{ url('/privacy-policy') }}" class="underline hover:text-gray-600">Kebijakan Privasi</a>.
        </p>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const track = document.getElementById('karir-hero-track');
        const dotsContainer = document.getElementById('karir-hero-dots');
        if (!track) return;

        const slides = Array.from(track.children);
        const total = slides.length;
        if (total <= 1) return;

        let current = 0;

        if (dotsContainer) {
            slides.forEach((_, idx) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
                dot.className = 'h-1.5 rounded-full transition-all duration-300 ' + (idx === 0 ? 'w-4 bg-white' : 'w-1.5 bg-white/50');
                dot.addEventListener('click', () => {
                    current = idx;
                    updateSlider();
                });
                dotsContainer.appendChild(dot);
            });
        }

        function updateSlider() {
            track.style.transform = `translateX(-${current * 100}%)`;
            if (dotsContainer) {
                Array.from(dotsContainer.children).forEach((dot, idx) => {
                    dot.className = 'h-1.5 rounded-full transition-all duration-300 ' + (idx === current ? 'w-4 bg-white' : 'w-1.5 bg-white/50');
                });
            }
        }

        setInterval(() => {
            current = (current + 1) % total;
            updateSlider();
        }, 3000);
    });
</script>
@endsection
