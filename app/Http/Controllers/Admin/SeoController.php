<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingSetting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Daftar semua key SEO yang dikelola per halaman dan tracking.
     */
    private array $seoKeys = [
        // --- SEO Per Halaman ---
        'seo_home_title',
        'seo_home_description',
        'seo_about_title',
        'seo_about_description',
        'seo_blog_title',
        'seo_blog_description',
        'seo_career_title',
        'seo_career_description',
        'seo_product_kaos_title',
        'seo_product_kaos_description',
        'seo_product_polo_title',
        'seo_product_polo_description',
        'seo_product_kemeja_title',
        'seo_product_kemeja_description',
        'seo_landing_kaos_title',
        'seo_landing_kaos_description',
        'seo_landing_kaos_custom_jakarta_title',
        'seo_landing_kaos_custom_jakarta_description',
        'seo_landing_poloshirt_custom_jakarta_title',
        'seo_landing_poloshirt_custom_jakarta_description',
        'seo_landing_polo_title',
        'seo_landing_polo_description',
        'seo_career_detail_title',
        'seo_career_detail_description',
        'seo_polo_detail_title',
        'seo_polo_detail_description',
        'seo_kemeja_detail_title',
        'seo_kemeja_detail_description',
        // --- Tracking ---
        'gtm_id_frontend',
        'gtm_id_marketing',
        'gtm_id_landing_kaos',
        'gtm_id_landing_polo',
    ];

    public function index()
    {
        $settings = LandingSetting::whereIn('key', $this->seoKeys)
            ->pluck('value', 'key')
            ->all();

        return view('admin.seo.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->only($this->seoKeys);

        foreach ($data as $key => $value) {
            LandingSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return redirect()->back()->with('success', 'Pengaturan SEO & Tracking berhasil diperbarui.');
    }
}
