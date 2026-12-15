<?php

namespace App\Http\Controllers\Admin;

use App\Models\Career;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $careers = Career::latest()->get();
        return view('admin.karir.index', compact('careers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.karir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'status' => 'required|in:open,closed',
            'is_active' => 'nullable',
            'description' => 'nullable|string',
            'salary' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'skills' => 'nullable|string',
            'apply_link' => 'nullable|string|max:255',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Career::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $file->hashName();
            $file->move(public_path('assets/images/careers'), $filename);
            $imagePath = 'careers/' . $filename;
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
        return view('admin.karir.edit', compact('career'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Career $career)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'status' => 'required|in:open,closed',
            'is_active' => 'nullable',
            'description' => 'nullable|string',
            'salary' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'skills' => 'nullable|string',
            'apply_link' => 'nullable|string|max:255',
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
                File::delete(public_path('assets/images/'.$career->image));
            }
            $file = $request->file('image');
            $filename = $file->hashName();
            $file->move(public_path('assets/images/careers'), $filename);
            $career->image = 'careers/' . $filename;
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
            File::delete(public_path('assets/images/'.$career->image));
        }
        $career->delete();

        return redirect()->route('admin.career.index')
            ->with('success', 'Lowongan kerja berhasil dihapus!');
    }

    public function upload(Request $request)
    {
        $inputName = $request->hasFile('upload') ? 'upload' : 'file';

        $request->validate([
            $inputName => 'required|file|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if ($request->hasFile($inputName)) {
            $file = $request->file($inputName);
            $filename = $file->hashName();
            $path = $file->storeAs('careers/attachments', $filename, 'public');
            $url = asset('storage/' . $path);

            if ($request->has('CKEditorFuncNum')) {
                $funcNum = $request->input('CKEditorFuncNum');
                return response("<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', 'Gambar berhasil diupload!');</script>")
                    ->header('Content-Type', 'text/html');
            }

            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
        }

        return response()->json(['uploaded' => 0, 'error' => ['message' => 'No file uploaded']], 400);
    }
}
