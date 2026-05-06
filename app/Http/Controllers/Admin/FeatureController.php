<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;
use Illuminate\Support\Facades\Storage;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::orderBy('sort_order')->get();
        return view('admin.features.index', compact('features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => Feature::max('sort_order') + 1,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = 'storage/' . $request->file('image')->store('features', 'public');
        }

        Feature::create($data);

        return redirect()->route('admin.home')->with('success', 'Keunggulan berhasil ditambahkan.');
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if it's in storage
            $oldImage = str_replace('storage/', '', $feature->image);
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $data['image'] = 'storage/' . $request->file('image')->store('features', 'public');
        }

        $feature->update($data);

        return redirect()->route('admin.home')->with('success', 'Keunggulan berhasil diperbarui.');
    }

    public function destroy(Feature $feature)
    {
        $oldImage = str_replace('storage/', '', $feature->image);
        if ($oldImage && Storage::disk('public')->exists($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        $feature->delete();
        return redirect()->back()->with('success', 'Keunggulan berhasil dihapus.');
    }
}
