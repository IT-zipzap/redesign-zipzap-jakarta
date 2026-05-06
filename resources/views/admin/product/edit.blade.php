@extends('layout.admin')

@section('title', 'Edit Produk: ' . $product->title)
@section('header', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto pb-20">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.product.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-zipzap-red transition-colors mb-4 group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span class="text-xs font-black uppercase tracking-widest">Kembali ke Katalog</span>
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Produk</h1>
        <p class="text-sm text-slate-500 font-medium font-serif italic">Perbarui informasi produk untuk menjaga landing page tetap akurat.</p>
    </div>

    <form action="{{ route('admin.product.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-8" x-data="{ 
        specs: {{ json_encode(old('specs', $product->specs ?? [''])) }},
        galleryPreviews: [],
        addSpec() { this.specs.push('') },
        removeSpec(index) { this.specs.splice(index, 1) },
        previewGallery(event) {
            this.galleryPreviews = [];
            const files = event.target.files;
            for (let i = 0; i < files.length; i++) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.galleryPreviews.push(e.target.result);
                };
                reader.readAsDataURL(files[i]);
            }
        }
    }">
        @csrf
        @method('PUT')

        <!-- Main Info Card -->
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kategori -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Kategori Produk</label>
                    <select name="category_id" required class="w-full bg-slate-50 border-2 border-slate-50 @error('category_id') border-red-500 @enderror rounded-2xl p-4 text-sm font-bold focus:border-zipzap-red focus:bg-white transition-all outline-none appearance-none">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>

                <!-- Judul -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Produk (Title)</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}" required class="w-full bg-slate-50 border-2 border-slate-50 @error('title') border-red-500 @enderror rounded-2xl p-4 text-sm font-bold focus:border-zipzap-red focus:bg-white transition-all outline-none">
                    @error('title') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Harga -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Harga (Tampilan)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                        <input type="text" name="price" value="{{ old('price', $product->price) }}" class="w-full bg-slate-50 border-2 border-slate-50 @error('price') border-red-500 @enderror rounded-2xl p-4 pl-12 text-sm font-bold focus:border-zipzap-red focus:bg-white transition-all outline-none">
                    </div>
                    @error('price') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>

                <!-- Subtitle -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Ringkasan Singkat (Subtitle)</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full bg-slate-50 border-2 border-slate-50 @error('short_description') border-red-500 @enderror rounded-2xl p-4 text-sm font-bold focus:border-zipzap-red focus:bg-white transition-all outline-none">
                    @error('short_description') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Description (CKEditor) -->
            <div class="space-y-3">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Deskripsi Lengkap</label>
                <div class="prose-editor @error('description') border-2 border-red-500 rounded-[2.2rem] @enderror">
                    <textarea name="description" id="description_editor">{!! old('description', $product->description) !!}</textarea>
                </div>
                @error('description') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
            </div>

            <!-- Important Info (CKEditor) -->
            <div class="space-y-3">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Info Penting / Catatan</label>
                <div class="prose-editor @error('important_info') border-2 border-red-500 rounded-[2.2rem] @enderror">
                    <textarea name="important_info" id="info_editor">{!! old('important_info', $product->important_info) !!}</textarea>
                </div>
                @error('important_info') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Specifications Card -->
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm p-8 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight uppercase">Daftar Spesifikasi</h3>
                    <p class="text-[10px] text-slate-400 font-bold tracking-widest">Tambahkan poin-poin fitur produk</p>
                </div>
                <button type="button" @click="addSpec()" class="px-4 py-2 bg-slate-50 text-slate-900 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-zipzap-red hover:text-white transition-all border border-slate-100">+ Tambah</button>
            </div>

            <div class="space-y-3">
                <template x-for="(spec, index) in specs" :key="index">
                    <div class="flex items-center gap-3 group">
                        <div class="w-2 h-2 rounded-full bg-zipzap-red/20 group-focus-within:bg-zipzap-red transition-colors shrink-0"></div>
                        <input type="text" name="specs[]" x-model="specs[index]" class="flex-1 bg-slate-50 border-2 border-slate-50 rounded-xl p-3 text-xs font-bold focus:border-zipzap-red focus:bg-white transition-all outline-none">
                        <button type="button" @click="removeSpec(index)" class="p-2 text-slate-300 hover:text-red-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2m3 4h.01"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Media Card -->
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Thumbnail -->
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Thumbnail Utama</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Gambar Cover Produk</p>
                    </div>
                    <div class="relative group aspect-square rounded-[2rem] overflow-hidden bg-slate-50 border-2 border-dashed @error('image') border-red-500 @else border-slate-200 @enderror flex flex-col items-center justify-center p-4">
                        <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer z-10" 
                                onchange="const reader = new FileReader(); reader.onload = (e) => { document.getElementById('preview_thumb').src = e.target.result; document.getElementById('preview_thumb').style.display = 'block'; if(document.getElementById('placeholder_thumb')) document.getElementById('placeholder_thumb').style.display = 'none'; }; reader.readAsDataURL(this.files[0]);">
                        <img id="preview_thumb" src="{{ $product->image ? asset('storage/' . $product->image) : '#' }}" class="{{ $product->image ? '' : 'hidden' }} w-full h-full object-cover">
                        @if(!$product->image)
                        <div id="placeholder_thumb" class="text-center">
                            <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @endif
                    </div>
                    @error('image') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>

                <!-- Gallery -->
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Gallery Foto</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Pilih beberapa foto sekaligus</p>
                    </div>
                    <div class="space-y-4">
                        <div class="relative group min-h-[150px] rounded-[2rem] overflow-hidden bg-slate-50 border-2 border-dashed @error('gallery.*') border-red-500 @else border-slate-200 @enderror flex flex-col items-center justify-center p-8 transition-all hover:bg-slate-100/50">
                            <input type="file" name="gallery[]" multiple class="absolute inset-0 opacity-0 cursor-pointer z-10" @change="previewGallery($event)">
                            <div class="text-center">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Update Gallery</span>
                            </div>
                        </div>
                        
                        <!-- New Gallery Preview Strip -->
                        <div x-show="galleryPreviews.length > 0" class="space-y-2" x-transition>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Preview Foto Baru:</p>
                            <div class="grid grid-cols-4 gap-2">
                                <template x-for="(preview, index) in galleryPreviews" :key="index">
                                    <div class="aspect-square rounded-xl overflow-hidden border border-slate-100 bg-white p-1">
                                        <img :src="preview" class="w-full h-full object-cover rounded-lg">
                                    </div>
                                </template>
                            </div>
                        </div>

                        @if($product->gallery)
                        <div class="space-y-2">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Foto Saat Ini:</p>
                            <div class="grid grid-cols-4 gap-2 opacity-50" :class="galleryPreviews.length > 0 ? 'opacity-20 translate-y-1' : ''">
                                @foreach($product->gallery as $img)
                                <div class="aspect-square rounded-lg overflow-hidden border border-slate-100">
                                    <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover">
                                </div>
                                @endforeach
                            </div>
                            <p x-show="galleryPreviews.length > 0" class="text-[9px] text-zipzap-red font-black uppercase tracking-widest animate-pulse">Foto lama akan diganti dengan yang baru jika disimpan.</p>
                        </div>
                        @endif
                    </div>
                    @error('gallery.*') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">Beberapa file tidak valid atau terlalu besar.</p> @enderror
                    @error('gallery') <p class="text-[10px] text-red-500 font-bold uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end gap-4">
            <label class="flex items-center gap-3 cursor-pointer group px-4 py-2 hover:bg-slate-50 rounded-xl transition-all">
                <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="w-5 h-5 rounded-lg border-2 border-slate-200 text-zipzap-red focus:ring-zipzap-red transition-all">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-900 transition-colors">Produk Aktif</span>
            </label>
            <button type="submit" class="bg-slate-900 text-white px-12 py-5 rounded-3xl font-black text-xs uppercase tracking-[0.15em] shadow-2xl shadow-slate-200 hover:bg-zipzap-red hover:shadow-red-500/20 transition-all transform hover:-translate-y-1">
                Simpan Produk
            </button>
        </div>
    </form>
</div>

@push('css')
<style>
    .ck-editor__editable {
        min-height: 200px;
        border-radius: 0 0 2rem 2rem !important;
        border: 2px solid #F1F5F9 !important;
        background-color: #F8FAFC !important;
        padding: 1.5rem !important;
        font-family: inherit !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        color: #0F172A !important;
    }
    .ck-focused {
        border-color: #EF4444 !important;
        background-color: white !important;
    }
    .ck-toolbar {
        border-radius: 2rem 2rem 0 0 !important;
        border: 2px solid #F1F5F9 !important;
        border-bottom: none !important;
        padding: 0.5rem !important;
        background: #F8FAFC !important;
    }
</style>
@endpush

@push('js')
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('file', file);
                data.append('_token', '{{ csrf_token() }}');

                fetch('{{ route('admin.product.upload') }}', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(result => resolve({ default: result.url }))
                .catch(error => reject(error));
            }));
        }
    }

    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    ['description_editor', 'info_editor'].forEach(id => {
        ClassicEditor
            .create(document.querySelector('#' + id), {
                extraPlugins: [MyCustomUploadAdapterPlugin],
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'insertTable', 'uploadImage', 'undo', 'redo']
            })
            .catch(error => console.error(error));
    });
</script>
@endpush
@endsection
