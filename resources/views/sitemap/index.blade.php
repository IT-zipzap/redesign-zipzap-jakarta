<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Static Routes (High Priority) -->
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('landing.kaos') }}</loc>
        <priority>1.0</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('landing.polo') }}</loc>
        <priority>1.0</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>

    <!-- Legal Pages (Low Priority) -->
    <url>
        <loc>{{ route('legal.privacy') }}</loc>
        <priority>0.3</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('legal.terms') }}</loc>
        <priority>0.3</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>

    <!-- Dynamic Blog Posts -->
    @foreach($blogs as $blog)
    <url>
        <loc>{{ url('/blog/' . $blog->slug) }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ $blog->updated_at->format('Y-m-d\TH:i:sP') }}</lastmod>
    </url>
    @endforeach

    <!-- Dynamic Career Pages -->
    @foreach($careers as $career)
    <url>
        <loc>{{ url('/career/' . $career->slug) }}</loc>
        <priority>0.6</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ $career->updated_at->format('Y-m-d\TH:i:sP') }}</lastmod>
    </url>
    @endforeach
</urlset>
