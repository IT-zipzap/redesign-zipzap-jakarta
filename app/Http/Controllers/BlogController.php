<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('author')->where('published_at', '<=', now());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('tag')) {
            $tag = $request->tag;
            $query->where('tags', 'like', "%\"{$tag}\"%");
        }

        $blogs = $query->latest('published_at')->paginate(6)->withQueryString();
            
        try {
            $featuredPost = Blog::with('author')
                ->where('is_featured', true)
                ->where('published_at', '<=', now())
                ->first();

            return view('frontend.blog.index', compact('blogs', 'featuredPost'));
        } catch (\Exception $e) {
            if (config('app.debug')) throw $e;
            return "Internal Error (Listing): " . $e->getMessage();
        }
    }

    public function show($slug)
    {
        try {
            $blog = Blog::with('author:id,name')
                ->where('slug', $slug)
                ->firstOrFail();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            if (config('app.debug')) throw $e;
            return "Internal Error (Fetching Blog): " . $e->getMessage();
        }
            
        $relatedPosts = Blog::where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->limit(3)
            ->get();

        // Latest posts (global, not just same category)
        $latestPosts = Blog::where('published_at', '<=', now())
            ->where('id', '!=', $blog->id)
            ->select('id', 'title', 'slug', 'image', 'published_at')
            ->latest('published_at')
            ->limit(4)
            ->get();

        // Collect all unique tags from published blogs
        $popularTags = Blog::where('published_at', '<=', now())
            ->whereNotNull('tags')
            ->select('tags')
            ->latest('published_at')
            ->take(50)
            ->get();
            
        $popularTags = $popularTags->pluck('tags')
            ->flatten()
            ->filter(fn($t) => is_string($t) && !empty(trim($t)))
            ->map(fn($t) => strtoupper(trim((string)$t)))
            ->unique()
            ->values()
            ->take(10);

        // Fetch categories
        $activeCategories = Blog::where('published_at', '<=', now())
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->get()
            ->pluck('category');

        try {
            return view('frontend.blog.detail', compact('blog', 'relatedPosts', 'latestPosts', 'popularTags', 'activeCategories'));
        } catch (\Exception $e) {
            if (config('app.debug')) throw $e;
            return "Internal Error (Rendering View): " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine();
        }
    }
}
