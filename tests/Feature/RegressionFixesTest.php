<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegressionFixesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_routes_that_rendered_500_are_now_gone(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            '/admin/clients',
            '/admin/features',
            '/admin/home-galleries',
            '/admin/faqs',
            '/admin/testimonials',
            '/admin/featured-products',
            '/admin/landing-page/seo',
            '/konveksi-jakarta',
            '/konveksi-kaos-jakarta',
            '/kaos-custom-jakarta',
            '/blog-1',
        ] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_live_admin_pages_still_work(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            '/admin/dashboard',
            '/admin/blog',
            '/admin/products',
            '/admin/leads',
            '/admin/career',
            '/admin/career-applications',
            '/admin/users',
            '/admin/seo',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_sitemap_points_at_real_product_urls(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/produksi-kaos-custom')
            ->assertSee('/produksi-kaos-polo');
    }

    public function test_lead_form_stores_a_valid_submission(): void
    {
        $this->postJson('/leads', [
            'name' => 'Budi Santoso',
            'whatsapp' => '081234567890',
            'institution' => 'PT Maju',
            'source' => 'contact_form',
        ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('leads', [
            'name' => 'Budi Santoso',
            'source' => 'contact_form',
        ]);
    }

    public function test_lead_form_rejects_an_unknown_source(): void
    {
        $this->postJson('/leads', [
            'name' => 'X',
            'whatsapp' => '0812',
            'source' => 'not-a-real-source',
        ])->assertStatus(422);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_lead_export_neutralises_formula_cells(): void
    {
        Lead::create([
            'name' => '=HYPERLINK("http://evil.test","click")',
            'whatsapp' => '081234567890',
            'source' => 'contact_form',
        ]);

        $response = $this->actingAs($this->admin())
            ->get('/admin/leads?export=excel')
            ->assertOk();

        $this->assertStringContainsString("'=HYPERLINK", $response->streamedContent());
    }

    public function test_deleting_a_blog_removes_its_thumbnail_from_public_assets(): void
    {
        $admin = $this->admin();
        $relative = 'blogs/regression-test.jpg';
        $absolute = public_path('assets/images/'.$relative);

        File::ensureDirectoryExists(dirname($absolute));
        File::put($absolute, 'placeholder');

        $blog = Blog::create([
            'title' => 'Regression',
            'slug' => 'regression-test',
            'category' => 'Edukasi',
            'content' => '<p>isi</p>',
            'image' => $relative,
            'author_id' => $admin->id,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete('/admin/blog/'.$blog->id)
            ->assertRedirect();

        $this->assertFileDoesNotExist($absolute);
        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
    }

    public function test_career_application_rejects_a_non_document_upload(): void
    {
        $this->post('/karir/lamar', $this->applicationPayload(
            UploadedFile::fake()->create('shell.php', 10, 'text/x-php')
        ))->assertSessionHasErrors('test_strength');
    }

    public function test_career_application_accepts_pdf_documents(): void
    {
        Storage::fake('local');

        $this->post('/karir/lamar', $this->applicationPayload(
            UploadedFile::fake()->create('test.pdf', 10, 'application/pdf')
        ))->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('career_applications', [
            'nama_lengkap' => 'Pelamar Uji',
            'status' => 'baru',
        ]);
    }

    private function applicationPayload(UploadedFile $file): array
    {
        return [
            'posisi' => 'Operator Produksi',
            'nama_lengkap' => 'Pelamar Uji',
            'nama_panggilan' => 'Uji',
            'alamat_domisili' => 'Jakarta Selatan',
            'whatsapp' => '081234567890',
            'email' => 'pelamar@example.test',
            'sim_c' => 'Tidak',
            'kendaraan_pribadi' => 'Ya',
            'laptop_pribadi' => 'Tidak',
            'lama_pengalaman' => '2 tahun',
            'test_strength' => $file,
            'test_iq' => UploadedFile::fake()->create('iq.pdf', 10, 'application/pdf'),
            'test_disc' => UploadedFile::fake()->create('disc.pdf', 10, 'application/pdf'),
            'test_personality' => UploadedFile::fake()->create('personality.pdf', 10, 'application/pdf'),
            'test_colorblind' => UploadedFile::fake()->create('colorblind.pdf', 10, 'application/pdf'),
        ];
    }
}
