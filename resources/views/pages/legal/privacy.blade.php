@extends('components.layouts.marketing')
@section('title', 'Privacy Policy - Zipzap Corporation')
@section('meta_description', 'Kebijakan Privasi Zipzap Corporation dalam mengelola data pelanggan.')
@section('content')

<!-- Simple Header -->
<div class="border-b border-slate-100 bg-white sticky top-0 z-50">
    <div class="max-w-4xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="javascript:history.back()" class="flex items-center gap-2 text-slate-500 hover:text-zipzap-red font-bold transition-colors text-sm uppercase tracking-widest">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <img width="428" height="428" loading="lazy" src="{{ asset('assets/images/logos/logo-tab-browser.webp') }}" alt="Zipzap" class="h-8">
    </div>
</div>

<div class="pt-16 pb-24 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        <h1 class="text-4xl font-black mb-8 uppercase tracking-tight">Privacy <span class="text-zipzap-red">Policy</span></h1>
        <div class="prose max-w-none text-slate-600 space-y-6">
            <p class="font-bold text-sm text-slate-400">Terakhir diperbarui: {{ date('d M Y') }}</p>
            
            <p>Zipzap Corporation ("kami", "kita", atau "milik kami") mengoperasikan situs web konveksijakarta.co.id (selanjutnya disebut "Layanan"). Halaman ini memberi tahu Anda tentang kebijakan kami terkait pengumpulan, penggunaan, dan pengungkapan data pribadi saat Anda menggunakan Layanan kami.</p>
            
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Pengumpulan Data</h2>
            <p>Kami mengumpulkan beberapa jenis informasi yang berbeda untuk berbagai tujuan guna menyediakan dan meningkatkan Layanan kami kepada Anda, termasuk informasi kontak seperti nama, alamat email, dan nomor telepon yang Anda berikan secara sukarela melalui formulir konsultasi/kontak.</p>
            
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Penggunaan Data</h2>
            <p>Zipzap Corporation menggunakan data yang dikumpulkan untuk berbagai tujuan:</p>
            <ul class="list-disc list-inside space-y-2 ml-4">
                <li>Menyediakan layanan pelanggan dan memproses pesanan konveksi Anda.</li>
                <li>Memberikan analisis atau informasi berharga agar kami dapat meningkatkan layanan kami.</li>
                <li>Memantau penggunaan Layanan untuk keperluan analitik dan pemasaran (termasuk iklan Google Ads/Meta Ads).</li>
            </ul>

            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Keamanan Data</h2>
            <p>Keamanan data Anda penting bagi kami. Kami berkomitmen untuk menjaga kerahasiaan informasi kontak Anda dan tidak akan menjualnya kepada pihak ketiga. Namun, ingatlah bahwa tidak ada metode transmisi melalui Internet atau metode penyimpanan elektronik yang 100% aman.</p>
        </div>
    </div>
</div>

<!-- Simple Footer -->
<div class="bg-slate-50 py-8 border-t border-slate-100">
    <div class="max-w-4xl mx-auto px-6 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
        &copy; {{ date('Y') }} ZipZap Corporation - All Right Reserved.
    </div>
</div>
@endsection
