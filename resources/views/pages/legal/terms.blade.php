@extends('components.layouts.marketing')
@section('title', 'Terms of Service - Zipzap Corporation')
@section('meta_description', 'Syarat dan Ketentuan layanan konveksi Zipzap Corporation.')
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
        <h1 class="text-4xl font-black mb-8 uppercase tracking-tight">Terms of <span class="text-zipzap-red">Service</span></h1>
        <div class="prose max-w-none text-slate-600 space-y-6">
            <p class="font-bold text-sm text-slate-400">Terakhir diperbarui: {{ date('d M Y') }}</p>
            
            <p>Harap baca Syarat dan Ketentuan ("Syarat", "Syarat dan Ketentuan") ini dengan saksama sebelum menggunakan situs web kami.</p>
            
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Akses ke Layanan</h2>
            <p>Akses Anda ke dan penggunaan Layanan dikondisikan pada penerimaan dan kepatuhan Anda terhadap Syarat ini. Syarat ini berlaku untuk semua pengunjung, pengguna, dan orang lain yang mengakses atau menggunakan Layanan. Dengan mengakses atau menggunakan Layanan, Anda setuju untuk terikat oleh Syarat ini.</p>
            
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Pemesanan dan Produksi</h2>
            <p>Proses pemesanan, spesifikasi desain, dan estimasi waktu produksi (SLA) tunduk pada kesepakatan tertulis (PO) antara Anda dan tim layanan pelanggan/sales kami. Perubahan spesifikasi setelah produksi berjalan dapat mengakibatkan penyesuaian biaya dan waktu pengerjaan.</p>

            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Pembayaran</h2>
            <p>Sistem pembayaran wajib dilakukan sesuai skema termin (DP dan Pelunasan) yang disepakati dan tercantum dalam faktur/invoice resmi dari Zipzap Corporation. Barang tidak akan dikirim sebelum pelunasan diselesaikan, kecuali ada kesepakatan khusus.</p>

            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-8 mb-4">Perubahan Kebijakan</h2>
            <p>Kami berhak, atas kebijakan kami sendiri, untuk mengubah atau mengganti Syarat ini kapan saja. Perubahan material akan diberitahukan dan berlaku sejak dipublikasikan di halaman ini.</p>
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
