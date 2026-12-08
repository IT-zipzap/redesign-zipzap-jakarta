<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_frontend_pages_are_accessible(): void
    {
        foreach ([
            '/cara-pemesanan',
            '/panduan-ukuran',
            '/faq',
            '/kontak',
            '/karir',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_size_chart_page_uses_official_kemeja_measurements(): void
    {
        $this->get('/panduan-ukuran?kategori=kemeja')
            ->assertOk()
            ->assertSee('Kemeja')
            ->assertSee('84 cm')
            ->assertSee('66 cm')
            ->assertSee('Toleransi')
            ->assertSee('size-chart-kemeja.webp');
    }

    public function test_faq_page_renders_existing_faq_content_and_filters(): void
    {
        $this->get('/faq')
            ->assertOk()
            ->assertSee('Berapa minimal pemesanan konveksi di ZIPZAP?')
            ->assertSee('data-faq-search', false)
            ->assertSee('data-faq-filter="garansi"', false)
            ->assertSee('FAQPage', false);
    }

    public function test_contact_page_reuses_lead_form_and_contact_details(): void
    {
        $response = $this->get('/kontak')
            ->assertOk()
            ->assertSee('Konsultasi Produksi Clothing')
            ->assertSee('business@zipzap.co.id')
            ->assertSee('+62 856-2785-299');

        $response->assertSee("fetch('/leads'", false);
    }

    public function test_career_page_links_to_official_recruitment_page(): void
    {
        $this->get('/karir')
            ->assertOk()
            ->assertSee('https://zipzap.co.id/recruitment/')
            ->assertSee('ALUR REKRUTMEN');
    }
}
