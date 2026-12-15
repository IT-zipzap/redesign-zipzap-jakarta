@extends('components.layouts.admin')

@section('title', 'Hero Slider Blog')
@section('header', 'Hero Slider Blog')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Hero Slider Blog</h1>
            <p class="text-sm text-slate-500 font-medium">Kelola gambar carousel di hero halaman Blog. Rekomendasi 1200 × 900 px (JPG, PNG, WEBP).</p>
        </div>
        <a href="{{ route('admin.blog.index') }}"
            class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-xl hover:bg-slate-50 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Blog
        </a>
    </div>

    @if(session('success'))
    <div class="p-4 bg-green-50 border border-green-100 text-green-600 text-sm font-bold rounded-2xl flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 bg-red-50 border border-red-100 text-red-600 text-sm font-bold rounded-2xl">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-6 sm:p-8">
        <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">Tambah Gambar</h2>
        <form action="{{ route('admin.blog-hero.store') }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-4 items-end">
            @csrf
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Gambar</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required
                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:bg-red-50 file:text-zipzap-red file:text-xs file:font-bold hover:file:bg-red-100">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Alt Text</label>
                <input type="text" name="alt" maxlength="255" placeholder="Deskripsi singkat gambar"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red">
            </div>
            <button type="submit"
                class="px-6 py-3 bg-zipzap-red hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-red-500/20">
                Upload
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($slides as $slide)
        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="aspect-[4/3] bg-slate-100">
                <img src="{{ asset('assets/images/' . $slide->image) }}" alt="{{ $slide->alt }}"
                    class="w-full h-full object-cover">
            </div>
            <div class="p-5 space-y-4">
                <form action="{{ route('admin.blog-hero.update', $slide) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <input type="text" name="alt" value="{{ $slide->alt }}" maxlength="255" placeholder="Alt text"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red">
                    <div class="flex items-center gap-3">
                        <div class="w-20">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Urutan</label>
                            <input type="number" name="sort_order" min="0" value="{{ $slide->sort_order }}"
                                class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold focus:outline-none focus:border-zipzap-red">
                        </div>
                        <label class="inline-flex items-center gap-2 mt-4 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked($slide->is_active)
                                class="rounded border-slate-300 text-zipzap-red focus:ring-zipzap-red">
                            <span class="text-xs font-bold text-slate-600">Aktif</span>
                        </label>
                    </div>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-[11px] text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-600 file:text-[11px] file:font-bold">
                    <button type="submit"
                        class="w-full px-4 py-2.5 bg-slate-900 hover:bg-zipzap-red text-white text-xs font-bold rounded-xl transition-all">
                        Simpan Perubahan
                    </button>
                </form>
                <form action="{{ route('admin.blog-hero.destroy', $slide) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-xl transition-all">
                        Hapus Gambar
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="md:col-span-2 bg-white rounded-[2rem] border border-dashed border-slate-300 p-12 text-center">
            <p class="text-sm font-bold text-slate-900 mb-1">Belum ada gambar hero.</p>
            <p class="text-xs text-slate-400">Hero akan memakai gambar artikel terbaru sampai Anda mengunggah gambar di atas.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
