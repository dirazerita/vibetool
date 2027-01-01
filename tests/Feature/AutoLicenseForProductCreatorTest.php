<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Saat admin menyetujui produk software yang diupload member, pembuat produk
 * otomatis mendapat lisensi untuk produknya sendiri agar bisa test.
 */
class AutoLicenseForProductCreatorTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'referral_code' => 'A'.Str::upper(Str::random(6)),
        ]);
    }

    private function makeMember(bool $canUpload = true): User
    {
        return User::factory()->create([
            'role' => 'member',
            'status' => 'active',
            'can_upload_product' => $canUpload,
            'referral_code' => 'U'.Str::upper(Str::random(6)),
        ]);
    }

    private function makeProduct(User $owner, string $type = 'software'): Product
    {
        return Product::create([
            'title' => 'Produk '.Str::random(5),
            'slug' => 'produk-'.Str::lower(Str::random(6)),
            'description' => 'desc',
            'price' => 100000,
            'commission_percent' => 30,
            'commission_percent_non_owner' => 30,
            'upline_percent' => 10,
            'upline_percent_non_owner' => 10,
            'creator_share_percent' => 0,
            'product_type' => $type,
            'license_duration' => 'lifetime',
            'is_active' => false,
            'approval_status' => 'pending',
            'created_by' => $owner->id,
        ]);
    }

    private function createWithAiAgent(User $admin, string $type): void
    {
        $this->actingAs($admin)->postJson('/admin/ai-agent/create-product', [
            'title' => 'Produk AI', 'description' => 'desc', 'product_type' => $type, 'price' => 100000,
            'thumbnail_path' => 'products/contoh.png', 'repo_url' => 'https://github.com/contoh/alat', 'activate' => true,
        ])->assertOk()->assertJsonPath('ok', true);
    }

    public function test_approve_software_product_creates_license_for_creator(): void
    {
        $admin = $this->makeAdmin();
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');

        $this->actingAs($admin)
            ->post('/admin/products/'.$product->id.'/approve')
            ->assertRedirect();

        $product->refresh();
        $this->assertEquals('approved', $product->approval_status);

        $license = License::where('product_id', $product->id)
            ->where('user_id', $creator->id)
            ->first();

        $this->assertNotNull($license, 'Lisensi harus dibuat untuk pembuat produk.');
        $this->assertNull($license->order_id, 'Lisensi dibuat tanpa order (auto-assign).');
        $this->assertNotNull($license->key);
        $this->assertNull($license->expires_at, 'Lisensi lifetime, expires_at null.');
    }

    public function test_approve_digital_product_does_not_create_license(): void
    {
        $admin = $this->makeAdmin();
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'digital');

        $this->actingAs($admin)
            ->post('/admin/products/'.$product->id.'/approve')
            ->assertRedirect();

        $license = License::where('product_id', $product->id)
            ->where('user_id', $creator->id)
            ->first();

        $this->assertNull($license);
    }

    public function test_double_approve_does_not_create_duplicate_license(): void
    {
        $admin = $this->makeAdmin();
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');

        // Approve pertama.
        $this->actingAs($admin)
            ->post('/admin/products/'.$product->id.'/approve')
            ->assertRedirect();

        $count = License::where('product_id', $product->id)
            ->where('user_id', $creator->id)
            ->count();

        $this->assertEquals(1, $count);

        // Approve kedua (idempoten — tidak buat duplikat).
        $this->actingAs($admin)
            ->post('/admin/products/'.$product->id.'/approve')
            ->assertRedirect();

        $countAfter = License::where('product_id', $product->id)
            ->where('user_id', $creator->id)
            ->count();

        $this->assertEquals(1, $countAfter, 'Tidak boleh ada lisensi duplikat.');
    }

    public function test_creator_sees_license_in_licenses_page(): void
    {
        $admin = $this->makeAdmin();
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');

        $this->actingAs($admin)
            ->post('/admin/products/'.$product->id.'/approve');

        $license = License::where('product_id', $product->id)->first();

        $response = $this->actingAs($creator)
            ->get('/dashboard/licenses')
            ->assertOk();

        $response->assertSee($product->title);
        $response->assertSee($license->key);
    }

    public function test_creator_license_is_accepted_by_the_license_api(): void
    {
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');
        $this->actingAs($this->makeAdmin())->post('/admin/products/'.$product->id.'/approve');
        $license = License::where('product_id', $product->id)->first();

        $this->postJson('/api/license/validate', [
            'key' => $license->key,
            'product_slug' => $product->slug,
            'device_fingerprint' => 'pc-pembuat',
        ])
            ->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('license.user.email', $creator->email);
    }

    public function test_other_keys_without_an_order_are_still_rejected_by_the_license_api(): void
    {
        $product = $this->makeProduct($this->makeMember(), 'software');
        License::create(['product_id' => $product->id, 'key' => 'STOK-0001']);
        License::create(['product_id' => $product->id, 'key' => 'LAIN-0001', 'user_id' => $this->makeMember()->id, 'assigned_at' => now()]);

        foreach (['STOK-0001', 'LAIN-0001'] as $key) {
            $this->postJson('/api/license/validate', ['key' => $key, 'product_slug' => $product->slug])
                ->assertStatus(404)
                ->assertJsonPath('error', 'license_not_found');
        }
    }

    public function test_changing_an_approved_product_to_software_gives_the_creator_one_license(): void
    {
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'digital');
        $this->actingAs($this->makeAdmin())->post('/admin/products/'.$product->id.'/approve');
        $this->assertSame(0, License::where('product_id', $product->id)->count());

        $form = ['title' => $product->title, 'price' => 100000, 'product_type' => 'software', 'license_duration' => 'lifetime'];
        foreach ([1, 2] as $save) {
            $this->actingAs($creator)
                ->put('/dashboard/member-products/'.$product->id, $form)
                ->assertSessionHasNoErrors()
                ->assertRedirect();
        }

        $this->assertSame([$creator->id], License::where('product_id', $product->id)->pluck('user_id')->all());
    }

    public function test_admin_saving_an_approved_product_also_gives_the_creator_a_license(): void
    {
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');
        $product->update(['approval_status' => 'approved']);

        $this->actingAs($this->makeAdmin())
            ->put('/admin/products/'.$product->id, [
                'title' => $product->title, 'price' => 100000, 'product_type' => 'software', 'license_duration' => 'lifetime', 'max_devices' => 1,
                'commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'is_active' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(1, License::where('product_id', $product->id)->where('user_id', $creator->id)->count());
    }

    public function test_ai_agent_product_gives_the_admin_a_license_right_away(): void
    {
        $admin = $this->makeAdmin();
        $this->createWithAiAgent($admin, 'software');

        $license = License::sole();
        $this->assertSame($admin->id, $license->user_id);
        $this->postJson('/api/license/validate', ['key' => $license->key, 'product_slug' => $license->product->slug])
            ->assertOk()
            ->assertJsonPath('valid', true);
    }

    public function test_ai_agent_creates_digital_products_without_a_license(): void
    {
        $this->createWithAiAgent($this->makeAdmin(), 'digital');

        $this->assertSame('digital', Product::sole()->product_type);
        $this->assertSame(0, License::count());
    }

    public function test_product_waiting_for_approval_does_not_give_a_license_yet(): void
    {
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');

        $this->actingAs($creator)
            ->put('/dashboard/member-products/'.$product->id, ['title' => $product->title, 'price' => 100000, 'product_type' => 'software', 'license_duration' => 'lifetime'])
            ->assertSessionHasNoErrors();

        $this->assertSame(0, License::where('product_id', $product->id)->count());
    }

    public function test_admin_license_page_shows_the_creator_license_as_given(): void
    {
        $admin = $this->makeAdmin();
        $creator = $this->makeMember();
        $product = $this->makeProduct($creator, 'software');
        $this->actingAs($admin)->post('/admin/products/'.$product->id.'/approve');

        $this->actingAs($admin)->get('/admin/licenses/'.$product->id)
            ->assertOk()
            ->assertViewHas('availableCount', 0)
            ->assertSee($creator->name)
            ->assertSee('Terpakai')
            ->assertSee('data-open="edit-modal"', false);

        $row = $this->actingAs($admin)->get('/admin/licenses')->assertOk()->viewData('products')->first();
        $this->assertSame([1, 0, 0], [(int) $row->total_licenses, (int) $row->available_licenses, (int) $row->waiting_orders]);
    }
}
