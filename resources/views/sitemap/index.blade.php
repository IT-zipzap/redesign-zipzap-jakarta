{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Static Routes (High Priority) -->
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/produksi-kaos-custom') }}</loc>
        <priority>1.0</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/produksi-kaos-polo') }}</loc>
        <priority>1.0</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>

    <!-- Main Pages -->
    <url>
        <loc>{{ url('/tentang-kami') }}</loc>
        <priority>0.8</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('katalog.index') }}</loc>
        <priority>0.9</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('blog.index') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('career.index') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('pages.cara-pemesanan') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('pages.panduan-ukuran') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('pages.faq') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ route('pages.kontak') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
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

    <!-- Dynamic Product Pages -->
    @foreach($products as $product)
    <url>
        <loc>{{ url('/produk/' . $product->slug) }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ $product->updated_at->format('Y-m-d\TH:i:sP') }}</lastmod>
    </url>
    @endforeach

    <!-- Dynamic Career Pages -->
    @foreach($careers as $career)
    <url>
        <loc>{{ url('/karir/' . $career->slug) }}</loc>
        <priority>0.6</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ $career->updated_at->format('Y-m-d\TH:i:sP') }}</lastmod>
    </url>
    @endforeach
</urlset>
