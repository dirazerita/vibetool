<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LicenseGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_all_software_and_the_requested_product_is_filled_in(): void
    {
        $this->makeProduct('Alat Satu');
        $this->makeProduct('Alat Dua');
        $this->makeProduct('Template Gratis', ['product_type' => 'free']);

        $this->actingAs($this->makeUser(['role' => 'admin']))->get('/admin/licenses/guide?produk=alat-satu')
            ->assertOk()
            ->assertSeeInOrder(['Alat Dua', 'Alat Satu'])
            ->assertDontSee('Template Gratis')
            ->assertSee('"product_slug": "<span x-text="slug">alat-satu</span>"', false);
    }

    public function test_seller_only_sees_their_own_software(): void
    {
        $seller = $this->makeUser(['can_upload_product' => true]);
        $this->makeProduct('Alat Penjual', ['created_by' => $seller->id]);
        $this->makeProduct('Alat Orang Lain');

        $this->actingAs($seller)->get('/dashboard/license-guide?produk=alat-orang-lain')
            ->assertOk()
            ->assertSee('Alat Penjual')
            ->assertDontSee('Alat Orang Lain')
            ->assertDontSee('alat-orang-lain');
    }

    public function test_guide_works_before_the_first_product_is_uploaded(): void
    {
        $this->actingAs($this->makeUser(['can_upload_product' => true]))->get('/dashboard/license-guide')
            ->assertOk()
            ->assertSee('slug-produk-anda');
    }

    public function test_guide_is_closed_to_guests_and_members_who_cannot_sell(): void
    {
        $this->get('/dashboard/license-guide')->assertRedirect('/login');
        $this->get('/admin/licenses/guide')->assertRedirect('/login');

        $this->actingAs($this->makeUser());
        $this->get('/dashboard/license-guide')->assertForbidden();
        $this->get('/admin/licenses/guide')->assertForbidden();
    }

    public function test_technical_document_is_public_and_every_link_to_a_section_works(): void
    {
        $this->makeProduct('Alat Satu');
        $document = $this->get('/docs/lisensi')->assertOk()->getContent();

        $this->actingAs($this->makeUser(['role' => 'admin']));
        $pages = $this->get('/admin/licenses/guide')->getContent().$this->get('/admin/products/create')->getContent();

        preg_match_all('/ id="([^"]+)"/', $document, $sections);
        preg_match_all('/href="#([^"]+)"/', $document, $inside);
        preg_match_all('/href="[^"]*\/docs\/lisensi#([^"]+)"/', $pages, $outside);

        $this->assertCount(2, array_unique($outside[1]));
        $this->assertSame([], array_values(array_diff([...$inside[1], ...$outside[1]], $sections[1])));
    }

    private function makeUser(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['status' => 'active']);
    }

    private function makeProduct(string $title, array $attributes = []): Product
    {
        return Product::create($attributes + [
            'title' => $title, 'slug' => str($title)->slug()->toString(), 'price' => 100000, 'product_type' => 'software', 'license_duration' => 'lifetime',
            'commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'creator_share_percent' => 0,
            'is_active' => true, 'approval_status' => 'approved',
        ]);
    }
}
