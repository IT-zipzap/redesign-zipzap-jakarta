@extends('components.layouts.admin')

@section('title', 'Detail Lamaran - ' . $careerApplication->nama_lengkap)
@section('page-title', 'Detail Lamaran Karir')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.career-applications.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gray-600 hover:text-gray-900">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Lamaran
        </a>

        <form action="{{ route('admin.career-applications.status', $careerApplication) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold">
                @foreach(['baru', 'diproses', 'diterima', 'ditolak'] as $st)
                    <option value="{{ $st }}" {{ $careerApplication->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-brand-red px-4 py-1.5 text-xs font-bold text-white hover:bg-brand-darkRed">
                Simpan Status
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 space-y-3">
            <h2 class="text-sm font-extrabold text-gray-900 border-b border-gray-100 pb-2">Data Pribadi</h2>
            <dl class="grid grid-cols-2 gap-3 text-xs">
                <div><dt class="text-gray-400">Posisi</dt><dd class="font-bold text-gray-900">{{ $careerApplication->posisi }}</dd></div>
                <div><dt class="text-gray-400">Nama Lengkap</dt><dd class="font-bold text-gray-900">{{ $careerApplication->nama_lengkap }}</dd></div>
                <div><dt class="text-gray-400">Nama Panggilan</dt><dd class="font-semibold text-gray-800">{{ $careerApplication->nama_panggilan }}</dd></div>
                <div><dt class="text-gray-400">Agama</dt><dd class="font-semibold text-gray-800">{{ $careerApplication->agama ?: '-' }}</dd></div>
                <div><dt class="text-gray-400">WhatsApp</dt><dd class="font-bold text-gray-900">{{ $careerApplication->whatsapp }}</dd></div>
                <div><dt class="text-gray-400">Email</dt><dd class="font-bold text-gray-900">{{ $careerApplication->email }}</dd></div>
                <div class="col-span-2"><dt class="text-gray-400">Alamat Domisili</dt><dd class="font-medium text-gray-800">{{ $careerApplication->alamat_domisili }}</dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 space-y-4">
            <h2 class="text-sm font-extrabold text-gray-900 border-b border-gray-100 pb-2">Fasilitas &amp; Pengalaman</h2>
            <dl class="grid grid-cols-3 gap-3 text-xs">
                <div><dt class="text-gray-400">SIM C</dt><dd class="font-bold text-gray-900">{{ $careerApplication->sim_c }}</dd></div>
                <div><dt class="text-gray-400">Kendaraan</dt><dd class="font-bold text-gray-900">{{ $careerApplication->kendaraan_pribadi }}</dd></div>
                <div><dt class="text-gray-400">Laptop</dt><dd class="font-bold text-gray-900">{{ $careerApplication->laptop_pribadi }}</dd></div>
                <div class="col-span-3"><dt class="text-gray-400">Lama Pengalaman</dt><dd class="font-bold text-gray-900">{{ $careerApplication->lama_pengalaman }}</dd></div>
            </dl>

            <h2 class="text-sm font-extrabold text-gray-900 border-b border-gray-100 pb-2 pt-2">Dokumen &amp; Assessment</h2>
            <div class="space-y-2 text-xs">
                @foreach([
                    'test_strength' => 'Strength Typology Test',
                    'test_iq' => 'IQ Test',
                    'test_disc' => 'DISC Personality Test',
                    'test_personality' => 'Personality Test',
                    'test_colorblind' => 'Tes Buta Warna',
                    'surat_pengalaman' => 'Surat Pengalaman Kerja',
                ] as $field => $label)
                    <div class="flex items-center justify-between rounded-xl border border-gray-100 bg-gray-50 px-3 py-2">
                        <span class="font-semibold text-gray-700">{{ $label }}</span>
                        @if($careerApplication->$field)
                            <a href="{{ route('admin.career-applications.file', [$careerApplication, $field]) }}" target="_blank"
                               class="font-bold text-brand-red hover:underline">
                                Lihat / Unduh <i class="fa-solid fa-arrow-up-right-from-square text-[10px] ml-1"></i>
                            </a>
                        @else
                            <span class="text-gray-400">Tidak diunggah</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
