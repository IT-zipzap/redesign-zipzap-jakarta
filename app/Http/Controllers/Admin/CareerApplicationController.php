<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareerApplicationController extends Controller
{
    public function index()
    {
        $applications = CareerApplication::latest()->paginate(15);

        return view('admin.career-applications.index', compact('applications'));
    }

    public function show(CareerApplication $careerApplication)
    {
        return view('admin.career-applications.show', compact('careerApplication'));
    }

    public function updateStatus(Request $request, CareerApplication $careerApplication)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,diterima,ditolak',
        ]);

        $careerApplication->update($validated);

        return back()->with('success', 'Status lamaran berhasil diperbarui.');
    }

    public function destroy(CareerApplication $careerApplication)
    {
        foreach (['test_strength', 'test_iq', 'test_disc', 'test_personality', 'test_colorblind', 'surat_pengalaman'] as $field) {
            if ($careerApplication->$field) {
                Storage::disk('public')->delete($careerApplication->$field);
            }
        }

        $careerApplication->delete();

        return redirect()
            ->route('admin.career-applications.index')
            ->with('success', 'Data lamaran berhasil dihapus.');
    }
}
