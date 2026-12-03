@extends('layout.admin')

@section('title', 'Manage Beranda')
@section('header', 'Pengaturan Beranda')

@section('content')
    <div x-data="{
        activeTab: 'hero',
    }">

        <!-- Tab Navigation -->
        <div class="flex flex-wrap gap-2 mb-8 bg-white p-2 rounded-2xl border border-slate-100 w-fit">
            <button @click="activeTab = 'hero'"
                :class="activeTab === 'hero' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Hero & Stats
            </button>
            <button @click="activeTab = 'trusted'"
                :class="activeTab === 'trusted' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Trusted By
            </button>
            <button @click="activeTab = 'features'"
                :class="activeTab === 'features' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Keunggulan
            </button>
            <button @click="activeTab = 'products'"
                :class="activeTab === 'products' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Pilihan Produk
            </button>
            <button @click="activeTab = 'gallery'"
                :class="activeTab === 'gallery' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Galeri Customer
            </button>
            <button @click="activeTab = 'faq'"
                :class="activeTab === 'faq' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                FAQ
            </button>
            <button @click="activeTab = 'testimoni'"
                :class="activeTab === 'testimoni' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Review Google
            </button>
            <button @click="activeTab = 'sections'"
                :class="activeTab === 'sections' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Section Lainnya
            </button>
        </div>

        <!-- Tab Contents -->
        <div class="space-y-6">

            <!-- Tab: Hero -->
            <div x-show="activeTab === 'hero'" x-transition
                class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
                <form action="{{ route('admin.home.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Management Hero Section</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <div>
                                <label class="flex items-center justify-between text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                    <span>Main Title</span>
                                    <span class="text-red-500 font-medium normal-case tracking-normal lowercase text-[10px]">*Gunakan &lt;span&gt;kata&lt;/span&gt; untuk warna merah</span>
                                </label>
                                <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? 'Bikin Kaos & Polo <span>Custom</span> Lebih Mudah!' }}"
                                    class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Subtitle /
                                    Description</label>
                                <textarea name="hero_subtitle" rows="4"
                                    class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-medium focus:ring-2 focus:ring-zipzap-red transition-all">{{ $settings['hero_subtitle'] ?? 'Kami hadir untuk memberikan solusi produksi Seragam, Polo Shirt, Kaos Oblong, dan Wearpack dengan hasil premium dan tepat waktu.' }}</textarea>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Hero
                                Image</label>
                            <div x-data="{ imageUrl: '{{ isset($settings['hero_banner']) ? asset('storage/' . $settings['hero_banner']) : asset('storage/site-assets/sectioncore.png') }}' }"
                                class="relative group aspect-[4/3] rounded-3xl overflow-hidden bg-slate-100 border-4 border-white shadow-lg mb-4">
                                <img :src="imageUrl"
                                    class="w-full h-full object-cover group-hover:opacity-50 transition-all">
                                <label
                                    class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer">
                                    <span
                                        class="bg-white text-slate-900 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Ganti
                                        Gambar</span>
                                    <input type="file" name="hero_banner" accept="image/*" class="hidden" @change="imageUrl = URL.createObjectURL($event.target.files[0])">
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 pt-8 border-t border-slate-50 flex justify-end">
                        <button type="submit"
                            class="bg-zipzap-red text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-100 hover:bg-red-700 transition-all">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>

            <!-- Tab: Trusted By (Logos) -->
            <div x-show="activeTab === 'trusted'" x-transition
                class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Client Logos (Trusted By)</h3>
                    <a href="{{ route('admin.clients.create') }}"
                        class="bg-slate-900 text-white px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest">Tambah
                        Logo</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach ($clients as $client)
                        <div
                            class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex flex-col items-center gap-4 relative group">
                            <img src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" class="h-12 w-auto object-contain">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $client->name }}
                            </p>
                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-all">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="p-1.5 bg-white text-red-500 rounded-lg shadow-sm hover:bg-red-50"
                                    onclick="return confirm('Hapus logo ini?')">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2m3 4h.01" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tab: Keunggulan (Features) -->
            <div x-show="activeTab === 'features'" x-transition
                class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Existing Features -->
                    <div class="lg:col-span-2">
                        <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Daftar Keunggulan</h3>
                        <div class="space-y-4">
                            @forelse ($features as $feature)
                            <div x-data="{ editing: false }" class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden">
                                <!-- View Mode -->
                                <div x-show="!editing" class="p-5 flex items-center gap-4">
                                    @if ($feature->image)
                                        <img src="{{ asset($feature->image) }}" class="w-14 h-14 object-contain rounded-xl bg-white border border-slate-100 p-1 shrink-0">
                                    @else
                                        <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                                            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-black text-slate-900">{{ $feature->title }}</p>
                                        <p class="text-xs text-slate-500 font-medium truncate">{{ $feature->description }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button @click="editing = true" class="p-2 bg-white rounded-xl hover:bg-blue-50 text-slate-400 hover:text-blue-600 transition-all border border-slate-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.features.destroy', $feature) }}" method="POST" onsubmit="return confirm('Hapus keunggulan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 bg-white rounded-xl hover:bg-red-50 text-slate-400 hover:text-red-600 transition-all border border-slate-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <!-- Edit Mode -->
                                <div x-show="editing" x-cloak class="p-5 bg-white">
                                    <form action="{{ route('admin.features.update', $feature) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="space-y-3">
                                            <input type="text" name="title" value="{{ $feature->title }}" class="w-full bg-slate-50 border-none rounded-xl p-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                                            <textarea name="description" rows="2" class="w-full bg-slate-50 border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-zipzap-red" required>{{ $feature->description }}</textarea>
                                            <div>
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Ganti Icon/Gambar (opsional)</label>
                                                <input type="file" name="image" accept="image/*" class="w-full bg-slate-50 border-none rounded-xl p-2 text-xs">
                                            </div>
                                            <div class="flex gap-2">
                                                <button type="submit" class="bg-zipzap-red text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-black transition-all">Simpan</button>
                                                <button type="button" @click="editing = false" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-slate-200 transition-all">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-12">
                                <p class="text-slate-400 font-bold">Belum ada keunggulan. Tambahkan yang pertama!</p>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Add New Feature -->
                    <div>
                        <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Tambah Keunggulan</h3>
                        <form action="{{ route('admin.features.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Judul</label>
                                    <input type="text" name="title" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" placeholder="Kualitas Premium" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi</label>
                                    <textarea name="description" rows="3" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-zipzap-red" placeholder="Deskripsi singkat keunggulan..." required></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Icon / Gambar (opsional)</label>
                                    <input type="file" name="image" accept="image/*" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-widest file:bg-zipzap-red file:text-white">
                                </div>
                                <button type="submit" class="w-full bg-zipzap-red text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-100 hover:bg-black transition-all">
                                    Simpan Keunggulan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tab: Pilihan Produk (Featured Categories) -->
            <div x-show="activeTab === 'products'" x-transition
                class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
                
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Kategori Unggulan (Pilihan Produk)</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Kelola nama kategori dan maksimal 5 gambar per kategori</p>
                    </div>
                    <button type="button" @click="document.getElementById('modal-add-featured').classList.remove('hidden')"
                        class="bg-slate-900 text-white px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest">Tambah Kategori</button>
                </div>

                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <ul class="list-disc list-inside text-sm text-red-600 font-bold">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredProducts as $product)
                        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-100 relative group">
                            <!-- Update Name Form -->
                            <form action="{{ route('admin.featured-products.update', $product) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                                @csrf @method('PUT')
                                <div class="flex items-center gap-2 mb-4">
                                    <input type="text" name="name" value="{{ $product->name }}" class="w-full bg-white border border-slate-200 rounded-xl p-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                                    <button type="submit" class="bg-zipzap-red text-white p-3 rounded-xl hover:bg-red-700 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </div>
                                <div class="mb-2">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Upload Tambahan (Batas: 5 Total)</label>
                                    <input type="file" name="images[]" multiple accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs font-medium cursor-pointer" onchange="this.form.submit()">
                                </div>
                            </form>

                            <!-- Existing Images -->
                            @if($product->images && count($product->images) > 0)
                                <div class="grid grid-cols-3 gap-2 mt-4">
                                    @foreach($product->images as $index => $img)
                                        <div class="relative group/img aspect-square rounded-lg overflow-hidden bg-white border border-slate-200">
                                            <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover">
                                            <form action="{{ route('admin.featured-products.deleteImage', [$product, $index]) }}" method="POST" class="absolute inset-x-0 bottom-0 p-1 opacity-0 group-hover/img:opacity-100 bg-gradient-to-t from-black/50 to-transparent">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full text-white bg-red-500 rounded text-[10px] font-bold py-1 hover:bg-red-600" onclick="return confirm('Hapus gambar ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Delete Product -->
                            <form action="{{ route('admin.featured-products.destroy', $product) }}" method="POST" class="absolute -top-3 -right-3">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 bg-red-100 text-red-500 rounded-full flex items-center justify-center shadow-sm border border-white hover:bg-red-500 hover:text-white transition-colors" onclick="return confirm('Hapus kategori ini beserta semua gambarnya?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2m3 4h.01"/></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Modal Add Featured Product -->
            <div id="modal-add-featured" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center">
                <div class="bg-white rounded-3xl p-8 max-w-md w-full m-4 relative shadow-2xl">
                    <button onclick="document.getElementById('modal-add-featured').classList.add('hidden')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Tambah Kategori Baru</h3>
                    <form action="{{ route('admin.featured-products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nama Kategori (Misal: Kaos)</label>
                                <input type="text" name="name" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Pilih Max 5 Gambar (Bisa Upload Langsung Sekaligus)</label>
                                <input type="file" name="images[]" multiple accept="image/*" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                            </div>
                            <button type="submit" class="w-full bg-zipzap-red text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-100 hover:bg-black transition-all">
                                Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tab: Galeri Customer -->
            <div x-show="activeTab === 'gallery'" x-transition
                class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Existing Gallery -->
                    <div class="lg:col-span-2">
                        <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Foto Galeri</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @forelse ($galleries as $gallery)
                            <div x-data="{ editing: false }" class="relative group">
                                <!-- View Mode -->
                                <div x-show="!editing" class="aspect-square rounded-2xl overflow-hidden bg-slate-100 border border-slate-100">
                                    <img src="{{ asset($gallery->image) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all">
                                        <p class="text-[10px] font-black text-white uppercase tracking-tight truncate">{{ $gallery->title }}</p>
                                    </div>
                                    <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                        <button @click="editing = true" class="p-1.5 bg-white rounded-lg shadow-sm text-slate-400 hover:text-blue-600">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.home-galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-white rounded-lg shadow-sm text-slate-400 hover:text-red-600">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <!-- Edit Mode -->
                                <div x-show="editing" x-cloak class="bg-white rounded-2xl border border-slate-200 p-4">
                                    <form action="{{ route('admin.home-galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="space-y-3">
                                            <input type="text" name="title" value="{{ $gallery->title }}" class="w-full bg-slate-50 border-none rounded-xl p-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                                            <div>
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Ganti Foto (opsional)</label>
                                                <input type="file" name="image" accept="image/*" class="w-full bg-slate-50 border-none rounded-xl p-2 text-xs">
                                            </div>
                                            <div class="flex gap-2">
                                                <button type="submit" class="bg-zipzap-red text-white px-4 py-2 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-black transition-all">Simpan</button>
                                                <button type="button" @click="editing = false" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-full text-center py-12">
                                <p class="text-slate-400 font-bold">Belum ada foto galeri. Tambahkan yang pertama!</p>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Add New Gallery Photo -->
                    <div>
                        <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Tambah Foto</h3>
                        <form action="{{ route('admin.home-galleries.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Judul Foto</label>
                                    <input type="text" name="title" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" placeholder="Seragam PT. Contoh" required>
                                </div>
                                <div x-data="{ preview: null }">
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Upload Foto</label>
                                    <input type="file" name="image" accept="image/*" required
                                        @change="preview = URL.createObjectURL($event.target.files[0])"
                                        class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-widest file:bg-zipzap-red file:text-white">
                                    <div x-show="preview" x-cloak class="mt-3 aspect-video bg-slate-50 rounded-2xl overflow-hidden border border-slate-100">
                                        <img :src="preview" alt="Preview" class="w-full h-full object-cover">
                                    </div>
                                </div>
                                <button type="submit" class="w-full bg-zipzap-red text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-100 hover:bg-black transition-all">
                                    Simpan Foto
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tab: FAQ -->
            <div x-show="activeTab === 'faq'" x-transition style="display: none;"
                class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
                
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Manajemen FAQ</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Kelola daftar pertanyaan dan jawaban</p>
                    </div>
                    <button type="button" @click="document.getElementById('modal-add-faq').classList.remove('hidden')"
                        class="bg-slate-900 text-white px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest">Tambah FAQ</button>
                </div>

                <div class="space-y-4">
                    @foreach($faqs as $faq)
                        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-100 relative group">
                            <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="flex flex-col gap-4">
                                @csrf @method('PUT')
                                
                                <div class="pr-8">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pertanyaan</label>
                                    <input type="text" name="question" value="{{ $faq->question }}" class="w-full bg-white border border-slate-200 rounded-xl p-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                                </div>
                                
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Jawaban</label>
                                    <textarea name="answer" rows="3" class="w-full bg-white border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-zipzap-red" required>{{ $faq->answer }}</textarea>
                                </div>
                                
                                <div class="flex justify-end mt-2">
                                    <button type="submit" class="bg-zipzap-red text-white px-6 py-2 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-black transition-colors">Simpan Perubahan</button>
                                </div>
                            </form>

                            <!-- Delete FAQ -->
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="absolute top-4 right-4 relative-form">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors bg-white p-2 rounded-lg border border-slate-200" onclick="return confirm('Hapus FAQ ini?')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2m3 4h.01"/></svg>
                                </button>
                            </form>
                            
                            <style>
                            .relative-form {
                                position: absolute;
                                top: 1.5rem;
                                right: 1.5rem;
                            }
                            </style>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Modal Add FAQ -->
            <div id="modal-add-faq" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center">
                <div class="bg-white rounded-3xl p-8 max-w-lg w-full m-4 relative shadow-2xl">
                    <button onclick="document.getElementById('modal-add-faq').classList.add('hidden')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Tambah FAQ Baru</h3>
                    <form action="{{ route('admin.faqs.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Pertanyaan</label>
                                <input type="text" name="question" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Jawaban</label>
                                <textarea name="answer" rows="4" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-zipzap-red" required></textarea>
                            </div>
                            <button type="submit" class="w-full bg-zipzap-red text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-100 hover:bg-black transition-all">
                                Simpan FAQ
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        <!-- Tab: Review Google / Testimoni -->
        <div x-show="activeTab === 'testimoni'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Existing Testimonials -->
                <div class="lg:col-span-2">
                    <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Daftar Testimoni</h3>
                    <div class="space-y-4">
                        @forelse($testimonials as $testi)
                        <div x-data="{ editing: false }" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                            <!-- View Mode -->
                            <div x-show="!editing" class="p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="flex text-yellow-400">
                                                @for($i = 0; $i < $testi->rating; $i++)
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-slate-600 text-sm mb-3 italic">"{{ $testi->content }}"</p>
                                        <p class="font-bold text-slate-900 text-sm">{{ $testi->name }}</p>
                                        @if($testi->position)
                                        <p class="text-xs text-slate-400">{{ $testi->position }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button @click="editing = true" class="p-2 bg-slate-50 rounded-xl hover:bg-blue-50 text-slate-400 hover:text-blue-600 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.testimonials.destroy', $testi) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 bg-slate-50 rounded-xl hover:bg-red-50 text-slate-400 hover:text-red-600 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Edit Mode -->
                            <div x-show="editing" x-cloak class="p-6 bg-slate-50">
                                <form action="{{ route('admin.testimonials.update', $testi) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="space-y-3">
                                        <div class="grid grid-cols-2 gap-3">
                                            <input type="text" name="name" value="{{ $testi->name }}" placeholder="Nama" class="bg-white border-none rounded-xl p-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" required>
                                            <input type="text" name="position" value="{{ $testi->position }}" placeholder="Jabatan" class="bg-white border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-zipzap-red">
                                        </div>
                                        <textarea name="content" rows="3" class="w-full bg-white border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-zipzap-red" required>{{ $testi->content }}</textarea>
                                        <div>
                                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Rating</label>
                                            <select name="rating" class="bg-white border-none rounded-xl p-3 text-sm font-bold focus:ring-2 focus:ring-zipzap-red">
                                                @for($r=5; $r>=1; $r--)
                                                <option value="{{ $r }}" {{ $testi->rating == $r ? 'selected' : '' }}>{{ $r }} ⭐</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="submit" class="bg-zipzap-red text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-black transition-all">Simpan</button>
                                            <button type="button" @click="editing = false" class="bg-slate-200 text-slate-600 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-slate-300 transition-all">Batal</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <p class="text-slate-400 font-bold">Belum ada testimoni. Tambahkan yang pertama!</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Add New Testimonial -->
                <div>
                    <h3 class="text-xl font-black text-slate-900 mb-6 uppercase tracking-tight">Tambah Testimoni</h3>
                    <form action="{{ route('admin.testimonials.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nama</label>
                                <input type="text" name="name" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red" placeholder="Budi Santoso" required>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Jabatan / Perusahaan</label>
                                <input type="text" name="position" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-zipzap-red" placeholder="HR Manager, PT. Techindo">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Isi Testimoni</label>
                                <textarea name="content" rows="4" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-zipzap-red" placeholder="Kualitas seragam sangat memuaskan..." required></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Rating</label>
                                <select name="rating" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red">
                                    <option value="5">5 ⭐ (Sangat Puas)</option>
                                    <option value="4">4 ⭐ (Puas)</option>
                                    <option value="3">3 ⭐ (Cukup)</option>
                                    <option value="2">2 ⭐ (Kurang)</option>
                                    <option value="1">1 ⭐ (Buruk)</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-zipzap-red text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-100 hover:bg-black transition-all">
                                Simpan Testimoni
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab: Section Lainnya (Video, Langkah Pemesanan, Tentang Kami, Konsultasi) -->
        <div x-show="activeTab === 'sections'" x-cloak class="bg-white rounded-[32px] p-8 border border-slate-100 shadow-sm">
            <form action="{{ route('admin.home.settings.update') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Judul Section Video Testimoni</label>
                        <input type="text" name="video_section_title" value="{{ $settings['video_section_title'] ?? 'Mengapa Banyak Perusahaan Memilih ZIPZAP sebagai Partner Konveksi?' }}"
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-zipzap-red transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Judul Section 4 Langkah Pemesanan</label>
                        <input type="text" name="order_steps_title" value="{{ $settings['order_steps_title'] ?? 'Proses Pemesanan Mudah & Terstruktur' }}"
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-zipzap-red transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Judul Section Tentang Kami &amp; Lokasi</label>
                        <input type="text" name="about_section_title" value="{{ $settings['about_section_title'] ?? 'Partner Konveksi Kaos dan Polo untuk Kebutuhan Korporat' }}"
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-zipzap-red transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Judul Section Konsultasi Mockup</label>
                        <input type="text" name="consultation_title" value="{{ $settings['consultation_title'] ?? 'Wujudkan Kebutuhan Konveksi Perusahaan Anda Bersama ZIPZAP' }}"
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-zipzap-red transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Deskripsi Konsultasi Mockup</label>
                        <textarea name="consultation_desc" rows="3"
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-zipzap-red transition-all">{{ $settings['consultation_desc'] ?? 'Konsultasikan kebutuhan seragam dan apparel perusahaan Anda bersama tim ZIPZAP. Dapatkan rekomendasi bahan, estimasi biaya, dan solusi produksi yang sesuai dengan kebutuhan bisnis Anda.' }}</textarea>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-zipzap-red transition-all shadow-lg">
                        Simpan Pengaturan Section
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
