<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Slug produk bisa diedit, dan slug lama tetap dikenali oleh link dan software yang sudah beredar. */
class ProductSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_seller_edit_the_slug_and_the_title_no_longer_changes_it(): void
    {
        $seller = $this->makeUser(['can_upload_product' => true]);
        $product = $this->makeProduct(['created_by' => $seller->id]);

        $save = [
            [$seller, fn (array $form) => $this->put("/dashboard/member-products/{$product->id}", $form + $this->form())],
            [$this->makeUser(['role' => 'admin']), fn (array $form) => $this->put("/admin/products/{$product->id}", $form + $this->adminForm())],
        ];
        foreach ($save as $i => [$user, $put]) {
            $this->actingAs($user);

            $put(['slug' => " Alat_Baru {$i}! "])->assertSessionHasNoErrors();
            $this->assertSame("alat-baru-{$i}", $product->fresh()->slug);

            // Judul diganti, slug dikosongkan, atau halaman lama yang belum punya isian slug: slug tetap.
            $put(['title' => 'Judul Lain', 'slug' => "alat-baru-{$i}"])->assertSessionHasNoErrors();
            $put(['title' => 'Judul Lain Lagi', 'slug' => ''])->assertSessionHasNoErrors();
            $put(['title' => 'Alat Uji'])->assertSessionHasNoErrors();
            $this->assertSame("alat-baru-{$i}", $product->fresh()->slug);
        }
    }

    public function test_new_product_uses_the_typed_slug_or_the_title(): void
    {
        $this->actingAs($this->makeUser(['can_upload_product' => true]));
        $this->post('/dashboard/member-products', ['title' => 'Alat Penjual Satu', 'slug' => ''] + $this->form())->assertSessionHasNoErrors();
        $this->post('/dashboard/member-products', ['title' => 'Alat Penjual Dua', 'slug' => 'dua'] + $this->form())->assertSessionHasNoErrors();

        $this->actingAs($this->makeUser(['role' => 'admin']));
        $this->post('/admin/products', ['title' => 'Alat Admin Satu'] + $this->adminForm())->assertSessionHasNoErrors();
        $this->post('/admin/products', ['title' => 'Alat Admin Dua', 'slug' => 'admin-dua'] + $this->adminForm())->assertSessionHasNoErrors();

        $this->assertSame(['alat-penjual-satu', 'dua', 'alat-admin-satu', 'admin-dua'], Product::orderBy('id')->pluck('slug')->all());
    }

    public function test_slug_of_another_product_is_rejected_even_when_it_is_an_old_one(): void
    {
        $other = $this->makeProduct(['title' => 'Alat Lain', 'slug' => 'nama-lama']);
        $other->update(['slug' => 'nama-baru']);
        $product = $this->makeProduct();

        $this->actingAs($this->makeUser(['role' => 'admin']));
        foreach (['nama-lama', 'nama-baru'] as $taken) {
            $this->put("/admin/products/{$product->id}", ['slug' => $taken] + $this->adminForm())->assertSessionHasErrors(['slug' => 'Slug ini sudah dipakai produk lain.']);
            $this->post('/admin/products', ['slug' => $taken] + $this->adminForm())->assertSessionHasErrors('slug');
        }
        // AI Agent memilih slug sendiri, jadi menghindarinya dengan akhiran angka.
        $this->postJson('/admin/ai-agent/create-product', ['title' => 'Nama Lama', 'description' => 'desc', 'product_type' => 'digital', 'price' => 1000, 'thumbnail_path' => 'products/a.png', 'repo_url' => 'https://contoh.test'])->assertOk();
        $this->assertSame('nama-lama-2', Product::latest('id')->value('slug'));

        // Judul yang sama dengan produk lain dulu berakhir di halaman galat 500.
        $this->post('/admin/products', $this->adminForm())->assertSessionHasErrors('slug');
        $this->assertSame('alat-uji', $product->fresh()->slug);

        // Produknya sendiri boleh kembali ke slug lamanya. Slug produk yang sudah dihapus boleh dipakai lagi.
        $this->put("/admin/products/{$other->id}", ['slug' => 'nama-lama'] + $this->adminForm())->assertSessionHasNoErrors();
        $other->delete();
        $this->put("/admin/products/{$product->id}", ['slug' => 'nama-baru'] + $this->adminForm())->assertSessionHasNoErrors();
    }

    public function test_old_links_keep_working_after_the_slug_changes(): void
    {
        $product = $this->makeProduct();
        $product->update(['slug' => 'alat-kedua']);
        $product->update(['slug' => 'alat-ketiga']);

        foreach (['alat-uji', 'alat-kedua'] as $old) {
            $this->get("/p/{$old}?ref=ABC123")->assertRedirect('/p/alat-ketiga?ref=ABC123');
            $this->getJson("/api/app/products/{$old}")->assertOk();
            $this->actingAs($this->makeUser())->get("/checkout/{$old}")->assertOk()->assertSee('/checkout/alat-ketiga');
        }
        $this->get('/p/alat-ketiga')->assertOk();
        $this->get('/p/tidak-ada')->assertNotFound();

        // Kembali ke slug pertama tidak membuat link berputar-putar.
        $product->update(['slug' => 'alat-uji']);
        $this->get('/p/alat-uji')->assertOk();
        $this->get('/p/alat-ketiga')->assertRedirect('/p/alat-uji');
    }

    public function test_old_claim_link_of_a_free_product_keeps_working(): void
    {
        $product = $this->makeProduct(['product_type' => 'free', 'price' => 0]);
        $product->update(['slug' => 'alat-gratis']);
        $member = $this->makeUser();

        $this->actingAs($member)->post('/free/alat-uji/claim')->assertRedirect();
        $this->assertSame(1, Order::where('user_id', $member->id)->where('product_id', $product->id)->count());

        // Software gratis yang sudah beredar masih mengirim slug lama.
        foreach (['alat-uji', 'alat-gratis'] as $slug) {
            $this->postJson('/api/auth/validate-member', ['email' => $member->email, 'password' => 'password', 'product_slug' => $slug])
                ->assertOk()->assertJsonPath('product.slug', 'alat-gratis')->assertJsonPath('matched_slug', $slug);
        }
    }

    public function test_licence_api_accepts_the_old_slug(): void
    {
        $seller = $this->makeUser();
        $product = $this->makeProduct(['created_by' => $seller->id]);
        License::create(['product_id' => $product->id, 'key' => 'UJI0-0000-0000-0001', 'user_id' => $seller->id, 'assigned_at' => now()]);
        $product->update(['slug' => 'alat-baru']);
        $check = fn (string|array $slug) => $this->postJson('/api/license/validate', ['key' => 'UJI0-0000-0000-0001', 'product_slug' => $slug]);

        $check('alat-uji')->assertOk()->assertJsonPath('license.product.slug', 'alat-baru')->assertJsonPath('license.matched_slug', 'alat-uji');
        $check('alat-baru')->assertOk()->assertJsonPath('license.matched_slug', 'alat-baru');
        $check(['lain', 'alat-uji'])->assertOk()->assertJsonPath('license.matched_slug', 'alat-uji');
        $check(['alat-uji', 'alat-baru'])->assertOk()->assertJsonPath('license.matched_slug', 'alat-baru');
        $check('lain')->assertNotFound();
    }

    public function test_slug_field_shows_the_saved_slug(): void
    {
        $product = $this->makeProduct();

        $this->actingAs($this->makeUser(['role' => 'admin']));
        $this->get("/admin/products/{$product->id}/edit")->assertOk()->assertSee('name="slug" id="slug" value="alat-uji" data-saved="alat-uji"', false);
        $this->get('/admin/products/create')->assertOk()->assertSee('name="slug" id="slug" value="" data-saved=""', false);
        $this->get("/admin/licenses/{$product->id}")->assertOk()->assertSee("/admin/products/{$product->id}/edit#slug", false);
    }

    private function form(): array
    {
        return ['title' => 'Alat Uji', 'price' => 50000, 'product_type' => 'software', 'license_duration' => 'lifetime', 'max_devices' => 1, 'file_url' => 'https://contoh.test/alat.zip'];
    }

    private function adminForm(): array
    {
        return $this->form() + ['commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'is_active' => 1];
    }

    private function makeUser(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['status' => 'active']);
    }

    private function makeProduct(array $attributes = []): Product
    {
        return Product::create($attributes + ['slug' => 'alat-uji', 'creator_share_percent' => 0, 'approval_status' => 'approved'] + $this->adminForm());
    }
}
