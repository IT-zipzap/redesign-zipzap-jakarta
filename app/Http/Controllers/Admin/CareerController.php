<?php

namespace App\Http\Controllers\Admin;

use App\Models\Career;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $careers = Career::latest()->get();
        return view('admin.career.index', compact('careers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.career.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:open,closed',
            'is_active' => 'boolean',
            'description' => 'required',
            'salary' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'skills' => 'nullable|string',
            'apply_link' => 'nullable|url|max:255',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Career::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('careers', 'public');
        }

        $skills = $request->skills ? array_map('trim', explode(',', $request->skills)) : [];
        $skills = array_filter($skills); // Remove empty values

        Career::create([
            'title' => $request->title,
            'slug' => $slug,
            'location' => $request->location,
            'image' => $imagePath,
            'status' => $request->status,
            'is_active' => $request->boolean('is_active', true),
            'description' => $request->description,
            'salary' => $request->salary,
            'employment_type' => $request->employment_type,
            'experience' => $request->experience,
            'education' => $request->education,
            'skills' => $skills,
            'apply_link' => $request->apply_link,
        ]);

        return redirect()->route('admin.career.index')
            ->with('success', 'Lowongan kerja berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Career $career)
    {
        return view('admin.career.edit', compact('career'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Career $career)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:open,closed',
            'is_active' => 'boolean',
            'description' => 'required',
            'salary' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'skills' => 'nullable|string',
            'apply_link' => 'nullable|url|max:255',
        ]);

        if ($request->title !== $career->title) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;
            while (Career::where('slug', $slug)->where('id', '!=', $career->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $career->slug = $slug;
        }

        if ($request->hasFile('image')) {
            if ($career->image) {
                Storage::disk('public')->delete($career->image);
            }
            $career->image = $request->file('image')->store('careers', 'public');
        }

        $skills = $request->skills ? array_map('trim', explode(',', $request->skills)) : [];
        $skills = array_filter($skills);

        $career->update([
            'title' => $request->title,
            'slug' => $career->slug,
            'location' => $request->location,
            'status' => $request->status,
            'is_active' => $request->boolean('is_active'),
            'description' => $request->description,
            'salary' => $request->salary,
            'employment_type' => $request->employment_type,
            'experience' => $request->experience,
            'education' => $request->education,
            'skills' => $skills,
            'apply_link' => $request->apply_link,
        ]);

        return redirect()->route('admin.career.index')
            ->with('success', 'Lowongan kerja berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Career $career)
    {
        if ($career->image) {
            Storage::disk('public')->delete($career->image);
        }
        $career->delete();

        return redirect()->route('admin.career.index')
            ->with('success', 'Lowongan kerja berhasil dihapus!');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('careers/attachments', $filename, 'public');

            return response()->json([
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
