@extends('components.layouts.admin')

@section('title', 'Lamaran Karir')
@section('page-title', 'Lamaran Karir')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-gray-900">Daftar Lamaran Masuk</h1>
            <p class="text-xs text-gray-500 mt-1">Kelola seluruh jawaban pelamar beserta link file PDF/gambar hasil assessment dan surat pengalaman kerja.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-xs whitespace-nowrap">
                <thead class="bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Pelamar</th>
                        <th class="px-4 py-3">Posisi</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Domisili &amp; Agama</th>
                        <th class="px-4 py-3">Fasilitas (SIM C / Kendaraan / Laptop)</th>
                        <th class="px-4 py-3">Pengalaman</th>
                        <th class="px-4 py-3">File Assessment &amp; Dokumen (PDF / Gambar)</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-gray-50/70 align-top">
                            <td class="px-4 py-3">
                                <p class="font-bold text-gray-900">{{ $app->nama_lengkap }}</p>
                                <p class="text-[11px] text-gray-500">{{ $app->nama_panggilan }}</p>
                            </td>
                            <td class="px-4 py-3 font-semibold text-gray-800">{{ $app->posisi }}</td>
                            <td class="px-4 py-3">
                                <p class="text-gray-800">{{ $app->whatsapp }}</p>
                                <p class="text-[11px] text-gray-500">{{ $app->email }}</p>
                            </td>
                            <td class="px-4 py-3 max-w-[200px] whitespace-normal">
                                <p class="text-gray-800 line-clamp-2">{{ $app->alamat_domisili }}</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Agama: {{ $app->agama ?: '-' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-700">SIM C: {{ $app->sim_c }}</span>
                                    <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-700">Kendaraan: {{ $app->kendaraan_pribadi }}</span>
                                    <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-700">Laptop: {{ $app->laptop_pribadi }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $app->lama_pengalaman }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1.5 max-w-[260px] whitespace-normal">
                                    @foreach([
                                        'test_strength' => 'Strength',
                                        'test_iq' => 'IQ',
                                        'test_disc' => 'DISC',
                                        'test_personality' => 'Personality',
                                        'test_colorblind' => 'Buta Warna',
                                        'surat_pengalaman' => 'Surat Kerja',
                                    ] as $field => $label)
                                        @if($app->$field)
                                            <a href="{{ route('admin.career-applications.file', [$app, $field]) }}" target="_blank"
                                               class="inline-flex items-center gap-1 rounded-md border border-red-200 bg-red-50 px-2 py-0.5 text-[10px] font-bold text-brand-red hover:bg-red-100">
                                                {{ $label }} <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($app->status) {
                                        'diproses' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                        default => 'bg-blue-50 text-blue-700 border-blue-200',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $badge }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $app->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.career-applications.show', $app) }}"
                                   class="inline-flex items-center rounded-lg bg-gray-900 px-3 py-1.5 text-[11px] font-bold text-white hover:bg-gray-700">
                                    Detail
                                </a>
                                <form action="{{ route('admin.career-applications.destroy', $app) }}" method="POST" class="inline" onsubmit="return confirm('Hapus lamaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-[11px] font-bold text-red-600 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-gray-500">Belum ada lamaran masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($applications->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
