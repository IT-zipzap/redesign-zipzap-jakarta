<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\CareerApplication;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::where('is_active', true)
            ->latest()
            ->get();

        return view('pages.karir.index', compact('careers'));
    }

    public function show($slug)
    {
        $career = Career::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Get some other openings for the sidebar/bottom
        $otherCareers = Career::where('is_active', true)
            ->where('id', '!=', $career->id)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.karir.detail', compact('career', 'otherCareers'));
    }

    public function apply(Request $request)
    {
        $careers = Career::where('is_active', true)->latest()->get();
        $selectedPosition = $request->query('posisi');

        return view('pages.karir.apply', compact('careers', 'selectedPosition'));
    }

    public function submitApplication(Request $request)
    {
        $validated = $request->validate([
            'posisi' => 'required|string|max:150',
            'nama_lengkap' => 'required|string|max:150',
            'nama_panggilan' => 'required|string|max:100',
            'alamat_domisili' => 'required|string|max:1000',
            'agama' => 'nullable|string|max:50',
            'whatsapp' => 'required|string|max:30',
            'email' => 'required|email|max:150',
            'sim_c' => 'required|in:Ya,Tidak',
            'kendaraan_pribadi' => 'required|in:Ya,Tidak',
            'laptop_pribadi' => 'required|in:Ya,Tidak',
            'test_strength' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'test_iq' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'test_disc' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'test_personality' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'test_colorblind' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'lama_pengalaman' => 'required|string|max:100',
            'surat_pengalaman' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        foreach (['test_strength', 'test_iq', 'test_disc', 'test_personality', 'test_colorblind', 'surat_pengalaman'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $validated[$fileField] = $request->file($fileField)->store('career-applications', 'public');
            }
        }

        CareerApplication::create($validated);

        return redirect()
            ->route('career.apply')
            ->with('success', 'Lamaran Anda berhasil dikirim! Tim HR ZIPZAP akan segera meninjau dan menghubungi Anda.');
    }
}
