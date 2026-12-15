<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Career;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    private string $baseUrl = 'https://zipzap.co.id';

    public function index(): Response
    {
        $sitemaps = [
            $this->baseUrl . '/sitemap-pages.xml',
            $this->baseUrl . '/sitemap-products.xml',
            $this->baseUrl . '/sitemap-blog.xml',
            $this->baseUrl . '/sitemap-careers.xml',
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($sitemaps as $loc) {
            $xml .= "  <sitemap>\n";
            $xml .= '    <loc>' . e($loc) . "</loc>\n";
            $xml .= "  </sitemap>\n";
        }
        $xml .= '</sitemapindex>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function pages(): Response
    {
        $paths = [
            '/',
            '/tentang-kami',
            '/produksi-kaos-custom',
            '/produksi-poloshirt-custom',
            '/katalog',
            '/blog',
            '/karir',
            '/cara-pemesanan',
            '/panduan-ukuran',
            '/faq',
            '/kontak',
        ];

        $urls = array_map(fn ($path) => [
            'loc' => $this->baseUrl . ($path === '/' ? '/' : $path),
            'lastmod' => null,
        ], $paths);

        return $this->renderUrlSet($urls);
    }

    public function products(): Response
    {
        $urls = Product::where('is_active', true)
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn ($p) => [
                'loc' => $this->baseUrl . '/katalog/' . $p->slug,
                'lastmod' => $p->updated_at?->toAtomString(),
            ])
            ->all();

        return $this->renderUrlSet($urls);
    }

    public function blog(): Response
    {
        $urls = Blog::where('published_at', '<=', now())
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn ($b) => [
                'loc' => $this->baseUrl . '/blog/' . $b->slug,
                'lastmod' => ($b->updated_at ?? $b->published_at)?->toAtomString(),
            ])
            ->all();

        return $this->renderUrlSet($urls);
    }

    public function careers(): Response
    {
        $urls = Career::where('is_active', true)
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn ($c) => [
                'loc' => $this->baseUrl . '/karir/' . $c->slug,
                'lastmod' => $c->updated_at?->toAtomString(),
            ])
            ->all();

        return $this->renderUrlSet($urls);
    }

    private function renderUrlSet(array $urls): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
            if (!empty($item['lastmod'])) {
                $xml .= '    <lastmod>' . e($item['lastmod']) . "</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }
}
