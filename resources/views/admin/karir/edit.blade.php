@extends('components.layouts.admin')

@section('title', 'Edit Lowongan')
@section('header', 'Manajemen Karir')

@push('css')
    <style>
        .ck-editor__editable {
            min-height: 400px !important;
            border-radius: 0 0 2rem 2rem !important;
            border: 1px solid #e2e8f0 !important;
            background: #fff !important;
            padding: 1rem 2rem !important;
        }

        .ck-toolbar {
            border-radius: 2rem 2rem 0 0 !important;
            background: #f8fafc !important;
            padding: 0.5rem 1rem !important;
        }

        /* CKEditor 5 Reset for Tailwind */
        .ck-content {
            font-family: inherit !important;
            line-height: 1.6 !important;
        }
        .ck-content h2 { font-size: 1.875rem !important; font-weight: 800 !important; margin-top: 2rem !important; margin-bottom: 1rem !important; color: #1e293b !important; }
        .ck-content h3 { font-size: 1.5rem !important; font-weight: 700 !important; margin-top: 1.5rem !important; margin-bottom: 0.75rem !important; color: #334155 !important; }
        .ck-content h4 { font-size: 1.25rem !important; font-weight: 600 !important; margin-top: 1rem !important; margin-bottom: 0.5rem !important; color: #475569 !important; }
        .ck-content ul { list-style-type: disc !important; padding-left: 1.5rem !important; margin-bottom: 1rem !important; display: block !important; }
        .ck-content ol { list-style-type: decimal !important; padding-left: 1.5rem !important; margin-bottom: 1rem !important; display: block !important; }
        .ck-content ul li, .ck-content ol li { margin-bottom: 0.5rem !important; display: list-item !important; }
        .ck-content blockquote { border-left: 4px solid #EF4444 !important; padding-left: 1rem !important; font-style: italic !important; color: #64748b !important; margin: 1.5rem 0 !important; }
        .ck-content a { color: #EF4444 !important; text-decoration: underline !important; font-weight: 600 !important; }
        
        /* Table Styles */
        .ck-content table { width: 100% !important; border-collapse: collapse !important; margin: 1.5rem 0 !important; }
        .ck-content table th, .ck-content table td { border: 1px solid #e2e8f0 !important; padding: 0.75rem 1rem !important; text-align: left !important; }
        .ck-content table th { background-color: #f8fafc !important; font-weight: 700 !important; }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto text-left">
    <!-- Breadcrumb & Title -->
    <div class="mb-8">
        <a href="{{ route('admin.career.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 hover:text-zipzap-red uppercase tracking-widest transition-colors mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7 7-7"/></svg>
            Kembali ke Daftar
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Lowongan</h1>
        <p class="text-sm text-slate-500 font-medium leading-relaxed mt-1">Perbarui rincian lowongan kerja untuk menarik kandidat yang tepat.</p>
    </div>

    <!-- Form Container -->
    <form action="{{ route('admin.career.update', $career) }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-20">
        @csrf
        @method('PUT')

        <!-- Main Content Card -->
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm p-8 space-y-8">
            <!-- Title -->
            <div class="space-y-2">
                <label for="title" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Nama Posisi / Jabatan</label>
                <input type="text" name="title" id="title" value="{{ old('title', $career->title) }}" placeholder="Contoh: Admin Bordir Komputer"
                    class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                @error('title') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Location & Status Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Location -->
                <div class="space-y-2">
                    <label for="location" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Lokasi Kerja</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $career->location) }}" placeholder="Contoh: Yogyakarta - Sleman"
                        class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                    @error('location') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label for="status" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Status Rekrutmen</label>
                    <div class="relative">
                        <select name="status" id="status" 
                            class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all appearance-none">
                            <option value="open" {{ old('status', $career->status) == 'open' ? 'selected' : '' }}>Open (Menerima Lamaran)</option>
                            <option value="closed" {{ old('status', $career->status) == 'closed' ? 'selected' : '' }}>Closed (Ditutup)</option>
                        </select>
                        <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    @error('status') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Detailed Attributes Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
                <!-- Salary -->
                <div class="space-y-2">
                    <label for="salary" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Gaji (Opsional)</label>
                    <input type="text" name="salary" id="salary" value="{{ old('salary', $career->salary) }}" placeholder="Contoh: Rp 2 jt-3 jt"
                        class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                    @error('salary') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                </div>

                <!-- Employment Type -->
                <div class="space-y-2">
                    <label for="employment_type" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Tipe Pekerjaan</label>
                    <input type="text" name="employment_type" id="employment_type" value="{{ old('employment_type', $career->employment_type ?? 'Penuh Waktu') }}" placeholder="Contoh: Penuh Waktu"
                        class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                    @error('employment_type') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                </div>

                <!-- Experience -->
                <div class="space-y-2">
                    <label for="experience" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Pengalaman</label>
                    <input type="text" name="experience" id="experience" value="{{ old('experience', $career->experience) }}" placeholder="Contoh: 1-3 tahun"
                        class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                    @error('experience') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                </div>

                <!-- Education -->
                <div class="space-y-2">
                    <label for="education" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Pendidikan Minimal</label>
                    <input type="text" name="education" id="education" value="{{ old('education', $career->education) }}" placeholder="Contoh: Minimal Diploma (D3)"
                        class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                    @error('education') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Skills / Tags -->
            <div class="space-y-2">
                <label for="skills" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Skill Tags (Pisahkan dengan koma)</label>
                <input type="text" name="skills" id="skills" value="{{ old('skills', is_array($career->skills) ? implode(', ', $career->skills) : $career->skills) }}" placeholder="Contoh: Adobe XD, Photoshop, Teamwork"
                    class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                <p class="text-[10px] text-slate-400 font-bold italic px-1 uppercase tracking-wider">Note: Gunakan koma untuk memisahkan setiap skill.</p>
                @error('skills') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Apply Link -->
            <div class="space-y-2">
                <label for="apply_link" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Link Pendaftaran / WhatsApp (Opsional)</label>
                <input type="url" name="apply_link" id="apply_link" value="{{ old('apply_link', $career->apply_link) }}" placeholder="Contoh: https://wa.me/62... atau https://forms.gle/..."
                    class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">
                <p class="text-[10px] text-slate-400 font-bold italic px-1 uppercase tracking-wider">Note: Kosongkan jika ingin menggunakan link WhatsApp default.</p>
                @error('apply_link') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image Upload -->
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Gambar Ilustrasi / Banner Posisi</label>
                <div class="relative group">
                    <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="previewImage(event)">
                    <label for="image" class="flex flex-col items-center justify-center w-full h-80 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2.5rem] cursor-pointer hover:bg-white hover:border-zipzap-red transition-all overflow-hidden relative">
                        <div id="preview-placeholder" class="flex flex-col items-center justify-center {{ $career->image ? 'hidden' : '' }}">
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-slate-300 mb-4 group-hover:text-zipzap-red transition-colors shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-400 group-hover:text-zipzap-red transition-colors">Klik untuk ganti gambar</p>
                        </div>
                        <img id="image-preview" src="{{ $career->image ? asset('assets/images/' . $career->image) : '#' }}" 
                            class="{{ $career->image ? '' : 'hidden' }} w-full h-full object-cover">
                        
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="px-6 py-2 bg-white text-zipzap-red rounded-full text-xs font-black uppercase tracking-widest shadow-xl">Ganti Gambar</span>
                        </div>
                    </label>
                </div>
                @error('image') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description Area (CKEditor) -->
            <div class="space-y-2">
                <label for="description" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Deskripsi & Persyaratan</label>
                <textarea name="description" id="editor" rows="15" placeholder="Tulis rincian pekerjaan, kualifikasi, dan cara melamar di sini..."
                    class="block w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-[2rem] text-slate-900 font-medium focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red transition-all">{{ old('description', $career->description) }}</textarea>
                @error('description') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Visibility Toggle -->
            <div class="space-y-4 pt-4 border-t border-slate-50">
                <div class="flex items-center justify-between p-6 bg-slate-50 rounded-3xl border border-slate-200">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Publikasikan Langsung?</p>
                        <p class="text-[10px] text-slate-500 font-medium uppercase tracking-wider">Jika nonaktif, lowongan akan disimpan sebagai draft.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $career->is_active) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-500/10 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-zipzap-red"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center gap-4">
            <button type="submit" class="flex-1 px-8 py-5 bg-zipzap-red hover:bg-red-700 text-white font-black uppercase tracking-widest rounded-2xl shadow-xl shadow-red-500/20 active:scale-[0.98] transition-all">
                Perbarui Lowongan Kerja
            </button>
            <a href="{{ route('admin.career.index') }}" class="px-8 py-5 bg-white border border-slate-200 text-slate-400 font-black uppercase tracking-widest rounded-2xl hover:bg-slate-50 hover:text-slate-600 transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

@push('js')
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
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

    // Custom Upload Adapter (Reused logic)
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('file', file);
                data.append('_token', '{{ csrf_token() }}');

                axios.post('{{ route("admin.career.upload") }}', data)
                    .then(response => {
                        resolve({ default: response.data.url });
                    })
                    .catch(error => {
                        reject(error);
                    });
            }));
        }
        abort() {}
    }

    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    ClassicEditor
        .create(document.querySelector('#editor'), {
            extraPlugins: [MyCustomUploadAdapterPlugin],
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'imageUpload', 'blockQuote', 'insertTable', 'undo', 'redo'
                ]
            },
            image: {
                toolbar: [
                    'imageStyle:inline', 'imageStyle:block', 'imageStyle:side', '|',
                    'toggleImageCaption', 'imageTextAlternative'
                ]
            }
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endpush
@endsection
