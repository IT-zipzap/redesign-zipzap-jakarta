<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ImageSeoService
{
    /**
     * Store an uploaded image with an SEO-friendly kebab-case filename,
     * optional WebP conversion/compression, and automatic image sitemap cache invalidation.
     *
     * @return string Relative path under public/assets/images/ (e.g. "products/kaos-cotton-combed-30s.webp")
     */
    public function storeOptimized(UploadedFile $file, string $directory, string $seoTitle, int $quality = 82): string
    {
        $directory = trim($directory, '/');
        $targetDir = public_path('assets/images/' . $directory);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $slug = Str::slug($seoTitle) ?: 'zipzap-image';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'webp');
        $canWebp = function_exists('imagewebp') && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
        $finalExt = $canWebp ? 'webp' : $ext;

        $filename = $this->uniqueFilename($targetDir, $slug, $finalExt);
        $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

        if ($canWebp && $ext !== 'webp') {
            $converted = $this->convertToWebp($file->getRealPath(), $destination, $ext, $quality);
            if (!$converted) {
                $file->move($targetDir, $filename);
            }
        } else {
            $file->move($targetDir, $filename);
        }

        $this->invalidateSitemap();

        return $directory . '/' . $filename;
    }

    /**
     * Delete an image file if it exists and invalidate the image sitemap cache.
     */
    public function deleteImage(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }
        $fullPath = public_path('assets/images/' . ltrim($relativePath, '/'));
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
        $this->invalidateSitemap();
    }

    public function invalidateSitemap(): void
    {
        Cache::forget('sitemap_images_xml');
    }

    private function uniqueFilename(string $dir, string $slug, string $ext): string
    {
        $candidate = $slug . '.' . $ext;
        $counter = 2;
        while (file_exists($dir . DIRECTORY_SEPARATOR . $candidate)) {
            $candidate = $slug . '-' . $counter . '.' . $ext;
            $counter++;
        }
        return $candidate;
    }

    private function convertToWebp(string $sourcePath, string $destPath, string $ext, int $quality): bool
    {
        $image = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($sourcePath),
            'png' => @imagecreatefrompng($sourcePath),
            default => null,
        };

        if (!$image) {
            return false;
        }

        if ($ext === 'png') {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        $result = @imagewebp($image, $destPath, $quality);
        imagedestroy($image);

        return (bool) $result;
    }
}
