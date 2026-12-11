<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogHeroSlide;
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

            $popularPosts = Blog::where('published_at', '<=', now())
                ->latest('published_at')
                ->take(3)
                ->get();

            $featuredId = $featuredPost?->id;
            $sidePosts = Blog::where('published_at', '<=', now())
                ->when($featuredId, fn($q) => $q->where('id', '!=', $featuredId))
                ->latest('published_at')
                ->take(3)
                ->get();

            $heroSlides = BlogHeroSlide::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($heroSlides->isEmpty()) {
                $heroSlides = Blog::where('published_at', '<=', now())
                    ->whereNotNull('image')
                    ->latest('published_at')
                    ->take(3)
                    ->get()
                    ->map(fn($post) => (object) [
                        'image' => $post->image,
                        'alt' => $post->image_alt ?: $post->title,
                    ]);
            }

            $featuredArticles = Blog::where('published_at', '<=', now())
                ->where('is_featured', true)
                ->latest('published_at')
                ->take(4)
                ->get();

            if ($featuredArticles->count() < 4) {
                $featuredArticles = $featuredArticles->concat(
                    Blog::where('published_at', '<=', now())
                        ->whereNotIn('id', $featuredArticles->pluck('id'))
                        ->latest('published_at')
                        ->take(4 - $featuredArticles->count())
                        ->get()
                );
            }

            $allCategories = Blog::where('published_at', '<=', now())
                ->whereNotNull('category')
                ->distinct()
                ->pluck('category');

            $topTags = Blog::where('published_at', '<=', now())
                ->whereNotNull('tags')
                ->latest('published_at')
                ->take(30)
                ->pluck('tags')
                ->flatten()
                ->filter(fn($t) => is_string($t) && !empty(trim($t)))
                ->map(fn($t) => trim((string)$t))
                ->unique()
                ->values()
                ->take(8);

            return view('pages.blog.index', compact('blogs', 'featuredPost', 'heroSlides', 'featuredArticles'));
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
                ->where('published_at', '<=', now())
                ->firstOrFail();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            abort(500);
        }
            
        $relatedPosts = Blog::where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->where('published_at', '<=', now()) // Prevent draft/scheduled posts from showing
            ->limit(3)
            ->get();

        // Latest posts (global, not just same category)
        $latestPosts = Blog::where('published_at', '<=', now())
            ->where('id', '!=', $blog->id)
            ->select('id', 'title', 'slug', 'image', 'published_at')
            ->latest('published_at')
            ->limit(3)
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
            return view('pages.blog.detail', compact('blog', 'relatedPosts', 'latestPosts', 'popularTags', 'activeCategories'));
        } catch (\Exception $e) {
            abort(500);
        }
    }
}
