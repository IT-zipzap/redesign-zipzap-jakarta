@extends('components.layout.admin')

@section('title', 'Tambah Logo Client')
@section('header', 'Tambah Logo Client')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
        <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nama Client</label>
                    <input type="text" name="name" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red transition-all" placeholder="PT. Contoh Indonesia">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Upload Logo (PNG/JPG/SVG/WebP)</label>
                    <div x-data="{ preview: null }" class="space-y-3">
                        <div class="relative group">
                            <input type="file" name="logo" accept="image/*" required
                                @change="preview = URL.createObjectURL($event.target.files[0])"
                                class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-zipzap-red transition-all cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-widest file:bg-zipzap-red file:text-white hover:file:bg-red-700">
                        </div>
                        <!-- Preview -->
                        <div x-show="preview" x-cloak class="bg-slate-50 rounded-2xl p-6 flex items-center justify-center border border-slate-100">
                            <img :src="preview" alt="Preview" class="h-12 w-auto object-contain">
                        </div>
                    </div>
                    <p class="mt-2 text-[10px] text-slate-400 font-bold uppercase tracking-widest">Rekomendasi: Logo transparan (PNG) dengan ukuran maksimal 2MB.</p>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-slate-50 flex justify-end gap-4">
                <a href="{{ route('admin.home') }}" class="px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-all">Batal</a>
                <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-zipzap-red transition-all shadow-lg shadow-slate-100">Simpan Logo</button>
            </div>
        </form>
    </div>
</div>
@endsection
