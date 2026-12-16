<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Career;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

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
            $this->baseUrl . '/sitemap-images.xml',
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

    public function images(): Response
    {
        $xml = Cache::remember('sitemap_images_xml', 3600, function () {
            $entries = [];

            // 1. Active Products
            Product::where('is_active', true)->get()->each(function ($p) use (&$entries) {
                $imgs = [];
                if (!empty($p->image)) {
                    $imgs[] = [
                        'loc' => $this->baseUrl . '/assets/images/' . ltrim($p->image, '/'),
                        'title' => $p->alt_text ?? $p->name,
                    ];
                }
                if (is_array($p->gallery)) {
                    foreach ($p->gallery as $g) {
                        $imgs[] = [
                            'loc' => $this->baseUrl . '/assets/images/' . ltrim($g, '/'),
                            'title' => $p->name . ' - Galeri ZIPZAP',
                        ];
                    }
                }
                if (!empty($imgs)) {
                    $entries[] = [
                        'loc' => $this->baseUrl . '/katalog/' . $p->slug,
                        'images' => $imgs,
                    ];
                }
            });

            // 2. Published Blogs
            Blog::where('published_at', '<=', now())->get()->each(function ($b) use (&$entries) {
                if (!empty($b->image)) {
                    $entries[] = [
                        'loc' => $this->baseUrl . '/blog/' . $b->slug,
                        'images' => [[
                            'loc' => $this->baseUrl . '/assets/images/' . ltrim($b->image, '/'),
                            'title' => $b->alt_text ?? $b->title,
                        ]],
                    ];
                }
            });

            // 3. Public static assets on main pages
            $staticImages = [];
            $imgRoot = public_path('assets/images');
            if (is_dir($imgRoot)) {
                $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($imgRoot));
                foreach ($it as $file) {
                    if (!$file->isFile()) continue;
                    $rel = str_replace('\\', '/', substr($file->getPathname(), strlen(public_path()) + 1));
                    if (preg_match('#^assets/images/(career-applications|blogs|products)/#', $rel)) continue;
                    if (!preg_match('/\.(webp|png|jpg|jpeg|svg)$/i', $rel)) continue;
                    $staticImages[] = [
                        'loc' => $this->baseUrl . '/' . $rel,
                        'title' => ucwords(str_replace('-', ' ', pathinfo($rel, PATHINFO_FILENAME))),
                    ];
                }
            }
            if (!empty($staticImages)) {
                $entries[] = [
                    'loc' => $this->baseUrl . '/',
                    'images' => $staticImages,
                ];
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
            foreach ($entries as $entry) {
                $out .= "  <url>\n";
                $out .= '    <loc>' . e($entry['loc']) . "</loc>\n";
                foreach ($entry['images'] as $img) {
                    $out .= "    <image:image>\n";
                    $out .= '      <image:loc>' . e($img['loc']) . "</image:loc>\n";
                    if (!empty($img['title'])) {
                        $out .= '      <image:title>' . e($img['title']) . "</image:title>\n";
                    }
                    $out .= "    </image:image>\n";
                }
                $out .= "  </url>\n";
            }
            $out .= '</urlset>';

            return $out;
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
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
