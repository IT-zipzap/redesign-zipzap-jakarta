<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::with('author')->latest()->paginate(20);
        return view('admin.blog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ['Edukasi', 'Tips & Trik', 'Inspirasi', 'Corporate', 'Guide'];
        return view('admin.blog.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
        ]);

        $slug = $request->input('slug') ? Str::slug($request->input('slug')) : Str::slug($request->title);
        // Ensure unique slug
        $originalSlug = $slug;
        $count = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        // Process tags from Tagify (JSON string)
        $tags = [];
        if ($request->input('tags')) {
            $tagList = json_decode($request->input('tags'), true);
            if (is_array($tagList)) {
                $tags = array_map(function($tag) {
                    return strtoupper($tag['value']);
                }, $tagList);
            }
        }

        // If this blog is set as featured, remove featured status from all others
        if ($request->boolean('is_featured')) {
            Blog::where('is_featured', true)->update(['is_featured' => false]);
        }

        Blog::create([
            'title' => $request->input('title'),
            'meta_title' => $request->input('meta_title'),
            'slug' => $slug,
            'category' => $request->input('category'),
            'excerpt' => Str::limit(strip_tags($request->input('content')), 160),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'canonical_url' => $request->input('canonical_url'),
            'content' => $request->input('content'),
            'image' => $imagePath,
            'image_alt' => $request->input('image_alt'),
            'is_featured' => $request->boolean('is_featured'),
            'author_id' => Auth::id(),
            'published_at' => $request->input('published_at') ?? now(),
            'tags' => $tags,
        ]);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil diterbitkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $categories = ['Edukasi', 'Tips & Trik', 'Inspirasi', 'Corporate', 'Guide'];
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
        ]);

        if ($request->input('slug') && $request->input('slug') !== $blog->slug) {
            $slug = Str::slug($request->input('slug'));
            $originalSlug = $slug;
            $count = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $blog->slug = $slug;
        } elseif ($request->title !== $blog->title && !$request->input('slug')) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $blog->slug = $slug;
        }

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $blog->image = $request->file('image')->store('blogs', 'public');
        }

        // Process tags from Tagify (JSON string)
        $tags = [];
        if ($request->input('tags')) {
            $tagList = json_decode($request->input('tags'), true);
            if (is_array($tagList)) {
                $tags = array_map(function($tag) {
                    return strtoupper($tag['value']);
                }, $tagList);
            }
        }

        // If this blog is set as featured, remove featured status from all others
        if ($request->boolean('is_featured')) {
            Blog::where('is_featured', true)->where('id', '!=', $blog->id)->update(['is_featured' => false]);
        }

        $blog->update([
            'title' => $request->input('title'),
            'meta_title' => $request->input('meta_title'),
            'slug' => $blog->slug,
            'category' => $request->input('category'),
            'excerpt' => Str::limit(strip_tags($request->input('content')), 160),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'canonical_url' => $request->input('canonical_url'),
            'content' => $request->input('content'),
            'image_alt' => $request->input('image_alt'),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $request->input('published_at'),
            'tags' => $tags,
        ]);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // Delete main thumbnail image
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        // BUG-01 FIX: Delete all inline attachment images from rich text editor content
        if ($blog->content) {
            preg_match_all('/\/storage\/(blog\/attachments\/[^"\s]+)/', $blog->content, $matches);
            if (!empty($matches[1])) {
                foreach ($matches[1] as $attachmentPath) {
                    Storage::disk('public')->delete($attachmentPath);
                }
            }
        }

        $blog->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    public function upload(\Illuminate\Http\Request $request)
    {
        $inputName = $request->hasFile('upload') ? 'upload' : 'file';

        $request->validate([
            $inputName => 'required|file|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if ($request->hasFile($inputName)) {
            $file = $request->file($inputName);
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('blog/attachments', $filename, 'public');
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
