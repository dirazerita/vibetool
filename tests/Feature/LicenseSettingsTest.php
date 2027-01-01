<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Slug produk dan jumlah PC per lisensi: tampil di tempat yang dicari, dan angkanya benar-benar dipakai API. */
class LicenseSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_changes_the_pc_limit_and_sold_keys_follow_it(): void
    {
        $admin = $this->makeUser(['role' => 'admin']);
        $product = $this->makeProduct(['created_by' => $admin->id]);
        License::create(['product_id' => $product->id, 'key' => 'ADMN-0000-0000-0001', 'user_id' => $admin->id, 'assigned_at' => now()]);

        $this->activate('pc-1')->assertOk();
        $this->activate('pc-2')->assertForbidden()->assertJsonPath('error', 'device_limit_exceeded');

        $this->actingAs($admin)->from("/admin/licenses/{$product->id}")->put("/admin/licenses/{$product->id}/max-devices", ['max_devices' => 2])
            ->assertRedirect("/admin/licenses/{$product->id}")->assertSessionHas('success');

        $this->activate('pc-2')->assertOk()->assertJsonPath('max_devices', 2);
        $this->activate('pc-3')->assertForbidden();
    }

    public function test_pc_limit_only_accepts_1_to_100_and_only_from_an_admin(): void
    {
        $product = $this->makeProduct();
        $free = $this->makeProduct(['title' => 'Alat Gratis', 'slug' => 'alat-gratis', 'product_type' => 'free']);

        $this->actingAs($this->makeUser())->put("/admin/licenses/{$product->id}/max-devices", ['max_devices' => 5])->assertForbidden();

        $this->actingAs($this->makeUser(['role' => 'admin']));
        foreach ([null, 0, 101, 'dua'] as $wrong) {
            $this->put("/admin/licenses/{$product->id}/max-devices", ['max_devices' => $wrong])->assertSessionHasErrors('max_devices');
        }
        $this->put("/admin/licenses/{$free->id}/max-devices", ['max_devices' => 2])->assertNotFound();

        $this->assertSame(1, $product->fresh()->max_devices);
    }

    public function test_seller_sets_the_pc_limit_in_the_product_form(): void
    {
        $seller = $this->makeUser(['can_upload_product' => true]);
        $form = ['title' => 'Alat Penjual', 'price' => 50000, 'product_type' => 'software', 'license_duration' => 'lifetime', 'file_url' => 'https://contoh.test/alat.zip'];

        $this->actingAs($seller)->post('/dashboard/member-products', $form + ['max_devices' => 3])->assertSessionHasNoErrors();
        $product = Product::sole();
        $this->assertSame(3, $product->max_devices);

        // Kiriman tanpa isian ini, misalnya dari halaman yang dibuka sebelum isiannya ada, tidak mengembalikan angkanya ke 1.
        $this->put("/dashboard/member-products/{$product->id}", $form)->assertSessionHasNoErrors();
        $this->assertSame(3, $product->fresh()->max_devices);

        $this->put("/dashboard/member-products/{$product->id}", $form + ['max_devices' => 1])->assertSessionHasNoErrors();
        $this->assertSame(1, $product->fresh()->max_devices);

        $this->put("/dashboard/member-products/{$product->id}", $form + ['max_devices' => 0])->assertSessionHasErrors('max_devices');
    }

    public function test_slug_and_pc_limit_are_shown_where_people_look_for_them(): void
    {
        $seller = $this->makeUser(['can_upload_product' => true]);
        $product = $this->makeProduct(['created_by' => $seller->id, 'max_devices' => 4]);

        $this->actingAs($seller)->get("/dashboard/member-products/{$product->id}/edit")->assertOk()
            ->assertSee('<code class="dk-key" id="product-slug">alat-uji</code>', false)->assertSee('Jumlah PC per Lisensi');

        $this->actingAs($this->makeUser(['role' => 'admin']));
        $this->get("/admin/products/{$product->id}/edit")->assertOk()
            ->assertSee('<code class="dk-key" id="product-slug">alat-uji</code>', false)->assertSee('Jumlah PC per Lisensi');
        $this->get("/admin/licenses/{$product->id}")->assertOk()
            ->assertSee('data-copy="alat-uji"', false)->assertSee('name="max_devices" id="max_devices" min="1" max="100" value="4"', false);
        $this->get('/admin/licenses')->assertOk()->assertSee('Slug: alat-uji');
    }

    public function test_slug_only_changes_when_the_title_changes(): void
    {
        $seller = $this->makeUser(['can_upload_product' => true]);
        $product = $this->makeProduct(['slug' => 'alat-uji-2', 'created_by' => $seller->id]);
        $form = ['title' => 'Alat Uji', 'price' => 100000, 'product_type' => 'software', 'license_duration' => 'lifetime', 'max_devices' => 1];
        $adminForm = $form + ['commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'is_active' => 1];

        $this->actingAs($seller)->put("/dashboard/member-products/{$product->id}", $form)->assertSessionHasNoErrors();
        $this->assertSame('alat-uji-2', $product->fresh()->slug);

        $this->actingAs($this->makeUser(['role' => 'admin']))->put("/admin/products/{$product->id}", $adminForm)->assertSessionHasNoErrors();
        $this->assertSame('alat-uji-2', $product->fresh()->slug);

        $this->put("/admin/products/{$product->id}", ['title' => 'Alat Baru'] + $adminForm)->assertSessionHasNoErrors();
        $this->assertSame('alat-baru', $product->fresh()->slug);
    }

    private function activate(string $device)
    {
        return $this->postJson('/api/license/validate', ['key' => 'ADMN-0000-0000-0001', 'product_slug' => 'alat-uji', 'device_fingerprint' => $device]);
    }

    private function makeUser(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['status' => 'active']);
    }

    private function makeProduct(array $attributes = []): Product
    {
        return Product::create($attributes + [
            'title' => 'Alat Uji', 'slug' => 'alat-uji', 'price' => 100000, 'product_type' => 'software', 'license_duration' => 'lifetime', 'max_devices' => 1,
            'commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'creator_share_percent' => 0,
            'is_active' => true, 'approval_status' => 'approved',
        ]);
    }
}
