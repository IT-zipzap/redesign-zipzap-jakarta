@extends('components.layouts.admin')

@section('title', 'Edit Artikel')
@section('header', 'Edit Artikel')

@push('css')
    <!-- Tagify -->
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <style>
        .ck-editor__editable {
            min-height: 400px !important;
            border-radius: 0 0 2rem 2rem !important;
        }

        .ck-toolbar {
            border-radius: 2rem 2rem 0 0 !important;
            background: #f8fafc !important;
            padding: 0.5rem 1rem !important;
        }

        .tagify {
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            padding: 0.5rem !important;
            background: #f8fafc !important;
        }

        /* CKEditor 5 Reset for Tailwind */
        .ck-content {
            font-family: inherit !important;
            line-height: 1.6 !important;
        }

        .ck-content h2 {
            font-size: 1.875rem !important;
            font-weight: 800 !important;
            margin-top: 2rem !important;
            margin-bottom: 1rem !important;
            color: #1e293b !important;
        }

        .ck-content h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.75rem !important;
            color: #334155 !important;
        }

        .ck-content h4 {
            font-size: 1.25rem !important;
            font-weight: 600 !important;
            margin-top: 1rem !important;
            margin-bottom: 0.5rem !important;
            color: #475569 !important;
        }

        .ck-content ul {
            list-style-type: disc !important;
            padding-left: 1.5rem !important;
            margin-bottom: 1rem !important;
            display: block !important;
        }

        .ck-content ol {
            list-style-type: decimal !important;
            padding-left: 1.5rem !important;
            margin-bottom: 1rem !important;
            display: block !important;
        }

        .ck-content ul li,
        .ck-content ol li {
            margin-bottom: 0.5rem !important;
            display: list-item !important;
        }

        .ck-content blockquote {
            border-left: 4px solid #EF4444 !important;
            padding-left: 1rem !important;
            font-style: italic !important;
            color: #64748b !important;
            margin: 1.5rem 0 !important;
        }

        .ck-content a {
            color: #EF4444 !important;
            text-decoration: underline !important;
            font-weight: 600 !important;
        }

        /* Table Styles */
        .ck-content table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin: 1.5rem 0 !important;
        }

        .ck-content table th,
        .ck-content table td {
            border: 1px solid #e2e8f0 !important;
            padding: 0.75rem 1rem !important;
            text-align: left !important;
        }

        .ck-content table th {
            background-color: #f8fafc !important;
            font-weight: 700 !important;
        }

        .tox-notifications-container {
            display: none !important;
        }

        .tox-statusbar__branding {
            display: none !important;
        }
    </style>
@endpush

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumb & Title -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="text-left">
                <a href="{{ route('admin.blog.index') }}"
                    class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 hover:text-zipzap-red uppercase tracking-widest transition-colors mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Artikel</h1>
                <p class="text-sm text-slate-500 font-medium leading-relaxed mt-1">Perbarui konten artikel Anda untuk
                    menjaga relevansi informasi.</p>
            </div>
            <a href="{{ route('blog.detail', $blog->slug) }}" target="_blank"
                class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-blue-500/20 gap-2 group uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Lihat Artikel Live
            </a>
        </div>

        <!-- Form Container -->
        <form action="{{ route('admin.blog.update', $blog) }}" method="POST" enctype="multipart/form-data"
            class="space-y-8 pb-20">
            @csrf
            @method('PUT')

            <!-- Main Content Card -->
            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm p-8 space-y-8">
                <!-- Title -->
                <div class="space-y-4">
                    <div class="space-y-2 text-left">
                        <label for="title" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Judul
                            Artikel</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}"
                            placeholder="Contoh: Panduan Memilih Bahan Kaos Distro"
                            class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                        @error('title')
                            <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug/Permalink -->
                    <div class="space-y-2 text-left">
                        <label for="slug" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Slug
                            / Permalink</label>
                        <div class="flex items-center gap-2 px-6 py-4 bg-slate-100 border border-slate-200 rounded-2xl">
                            <span class="text-sm font-bold text-slate-400 shrink-0">konveksijakarta.co.id/blog/</span>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $blog->slug) }}"
                                placeholder="judul-artikel-otomatis"
                                class="bg-transparent border-none p-0 w-full text-slate-600 font-bold focus:ring-0 placeholder-slate-400">
                        </div>
                        <p class="text-[10px] text-slate-400 font-bold px-1 uppercase tracking-widest">Berhati-hatilah
                            mengganti slug pada artikel yang sudah terbit karena bisa merusak link lama.</p>
                        @error('slug')
                            <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Category & Featured Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
                    <!-- Category -->
                    <div class="space-y-2">
                        <label for="category"
                            class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Kategori</label>
                        <div class="relative">
                            <select name="category" id="category"
                                class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all appearance-none">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}"
                                        {{ old('category', $blog->category) == $cat ? 'selected' : '' }}>{{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        @error('category')
                            <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Featured Toggle -->
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Pilihan
                            Artikel</label>
                        <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl h-[58px]">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1"
                                    {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }} class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-500/10 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-zipzap-red">
                                </div>
                                <span class="ms-3 text-sm font-bold text-slate-700">Tampilkan di Pilihan Artikel</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Image Upload & Alt -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Thumbnail
                            Artikel</label>
                        <div class="relative group">
                            <input type="file" name="image" id="image" class="hidden" accept="image/*"
                                onchange="previewImage(event)">
                            <label for="image"
                                class="flex flex-col items-center justify-center w-full h-80 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2.5rem] cursor-pointer hover:bg-white hover:border-zipzap-red transition-all overflow-hidden relative">
                                <div id="preview-placeholder"
                                    class="flex flex-col items-center justify-center {{ $blog->image ? 'hidden' : '' }}">
                                    <div
                                        class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-slate-300 mb-4 group-hover:text-zipzap-red transition-colors shadow-sm">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p
                                        class="text-sm font-bold text-slate-400 group-hover:text-zipzap-red transition-colors">
                                        Klik untuk ubah gambar</p>
                                </div>
                                <img id="image-preview" src="{{ $blog->image ? asset('assets/images/' . $blog->image) : '#' }}"
                                    class="{{ $blog->image ? '' : 'hidden' }} w-full h-full object-cover">

                                <!-- Hover Overlay -->
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span
                                        class="px-6 py-2 bg-white text-zipzap-red rounded-full text-xs font-black uppercase tracking-widest shadow-xl">Ganti
                                        Gambar</span>
                                </div>
                            </label>
                        </div>
                        @error('image')
                            <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label for="image_alt"
                                class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Alt Text Gambar
                                (SEO)</label>
                            <textarea name="image_alt" id="image_alt" rows="4" placeholder="Deskripsikan gambar untuk Google..."
                                class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">{{ old('image_alt', $blog->image_alt) }}</textarea>
                            <p class="text-[10px] text-slate-400 font-bold px-1 uppercase tracking-widest">Sangat membantu
                                optimasi di Google Image Search.</p>
                        </div>

                        <!-- Tags Area -->
                        <div class="space-y-2">
                            <label for="tags"
                                class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Tags
                                Artikel</label>
                            <input name="tags" id="tags"
                                value="{{ old('tags', is_array($blog->tags) ? implode(',', $blog->tags) : '') }}"
                                placeholder="Ketik tag dan tekan Enter..."
                                class="bg-slate-50 border border-slate-200 rounded-2xl w-full">
                            @error('tags')
                                <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="space-y-2 text-left">
                    <label for="content" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Konten
                        Artikel</label>
                    <div class="mt-1">
                        <textarea id="editor" name="content"
                            class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-medium min-h-[400px] focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">{{ old('content', $blog->content) }}</textarea>
                    </div>
                    @error('content')
                        <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Published At -->
                <div class="space-y-2 max-w-xs text-left">
                    <label for="published_at"
                        class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Tanggal Terbit</label>
                    <input type="date" name="published_at" id="published_at"
                        value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d') : $blog->created_at->format('Y-m-d')) }}"
                        class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                    @error('published_at')
                        <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- SEO ADVANCED SETTINGS -->
            <div class="bg-slate-900 rounded-[2.5rem] p-8 space-y-8 shadow-2xl">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-red-500/20 rounded-2xl flex items-center justify-center text-red-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-white tracking-tight">SEO Advanced Settings</h3>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Optimalkan artikel di hasil
                            pencarian Google</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Meta Title -->
                    <div class="space-y-2 text-left">
                        <label for="meta_title"
                            class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Meta Title (SEO
                            Title)</label>
                        <input type="text" name="meta_title" id="meta_title"
                            value="{{ old('meta_title', $blog->meta_title) }}"
                            placeholder="Judul yang muncul di Google..."
                            class="block w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white font-bold placeholder-white/20 focus:outline-none focus:ring-4 focus:ring-red-500/20 focus:border-red-500 transition-all">
                        <p class="text-[10px] text-slate-500 font-bold px-1 uppercase tracking-widest">Ideal: 50-60
                            Karakter</p>
                    </div>

                    <!-- Meta Keywords -->
                    <div class="space-y-2 text-left">
                        <label for="meta_keywords"
                            class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Meta Keywords</label>
                        <input type="text" name="meta_keywords" id="meta_keywords"
                            value="{{ old('meta_keywords', $blog->meta_keywords) }}"
                            placeholder="Contoh: konveksi kaos, sablon berkualitas, vendor distro"
                            class="block w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white font-bold placeholder-white/20 focus:outline-none focus:ring-4 focus:ring-red-500/20 focus:border-red-500 transition-all">
                        <p class="text-[10px] text-slate-500 font-bold px-1 uppercase tracking-widest">Pisahkan dengan koma
                        </p>
                    </div>
                </div>

                <!-- Meta Description -->
                <div class="space-y-2 text-left">
                    <label for="meta_description"
                        class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Meta Description</label>
                    <textarea name="meta_description" id="meta_description" rows="3"
                        placeholder="Ringkasan singkat yang muncul di bawah judul di Google..."
                        class="block w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white font-bold placeholder-white/20 focus:outline-none focus:ring-4 focus:ring-red-500/20 focus:border-red-500 transition-all">{{ old('meta_description', $blog->meta_description) }}</textarea>
                    <p class="text-[10px] text-slate-500 font-bold px-1 uppercase tracking-widest">Ideal: 150-160 Karakter
                    </p>
                </div>

                <!-- Canonical URL -->
                <div class="space-y-2 text-left">
                    <label for="canonical_url"
                        class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Canonical URL
                        (Opsional)</label>
                    <input type="url" name="canonical_url" id="canonical_url"
                        value="{{ old('canonical_url', $blog->canonical_url) }}"
                        placeholder="https://example.com/original-article"
                        class="block w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white font-bold placeholder-white/20 focus:outline-none focus:ring-4 focus:ring-red-500/20 focus:border-red-500 transition-all">
                    <p class="text-[10px] text-slate-500 font-bold px-1 uppercase tracking-widest">Isi jika artikel ini
                        berasal dari sumber lain atau ingin mengarahkan Google ke URL utama.</p>
                    @error('canonical_url')
                        <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center gap-4">
                <button type="submit"
                    class="flex-1 px-8 py-5 bg-zipzap-red hover:bg-red-700 text-white font-black uppercase tracking-widest rounded-2xl shadow-xl shadow-red-500/20 active:scale-[0.98] transition-all">
                    Perbarui Artikel
                </button>
                <a href="{{ route('admin.blog.index') }}"
                    class="px-8 py-5 bg-white border border-slate-200 text-slate-400 font-black uppercase tracking-widest rounded-2xl hover:bg-slate-50 hover:text-slate-600 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>

    @push('js')
        <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
        <script>
            // Initialize CKEditor 4 Full
            if (typeof CKEDITOR !== 'undefined' && document.querySelector('#editor')) {
                CKEDITOR.replace('editor', {
                    versionCheck: false,
                    height: 500,
                    // Allow all HTML tags and classes
                    allowedContent: true,
                    extraPlugins: 'sourcearea,justify,colorbutton,font',
                    // File upload configuration
                    filebrowserUploadUrl: "{{ route('admin.blog.upload', ['_token' => csrf_token()]) }}",
                    filebrowserUploadMethod: 'form'
                });
            }

            // Initialize Tagify
            var input = document.querySelector('input[name=tags]');
            new Tagify(input, {
                whitelist: ["PROMOSI", "EVENT", "TIPS", "GUIDE", "CORPORATE", "INSPIRASI"],
                dropdown: {
                    maxItems: 20,
                    classname: "tags-look",
                    enabled: 0,
                    closeOnSelect: false
                }
            });

            function previewImage(event) {
                const reader = new FileReader();
                const placeholder = document.getElementById('preview-placeholder');
                const preview = document.getElementById('image-preview');

                reader.onload = function() {
                    if (reader.readyState == 2) {
                        preview.src = reader.result;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>
    @endpush
@endsection
