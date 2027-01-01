<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** "Buat Lisensi" di halaman Kelola: kunci otomatis dengan jumlah PC dan masa berlaku sendiri, langsung diterima software. */
class AdminCreateLicenseTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->product = $this->makeProduct();
        $this->actingAs($this->makeUser(['role' => 'admin']));
    }

    public function test_generated_keys_work_in_the_software_with_their_own_pc_limit(): void
    {
        $this->create(['count' => 3, 'device_limit' => 2, 'owner_name' => 'Budi'])->assertRedirect($this->page())->assertSessionHas('new_keys');

        $keys = License::orderBy('id')->pluck('key');
        $this->assertCount(3, $keys->unique());
        $this->assertSame($keys->all(), session('new_keys'));
        $keys->each(fn ($key) => $this->assertMatchesRegularExpression('/^[A-Z0-9]{4}(-[A-Z0-9]{4}){3}$/', $key));
        $this->get($this->page())->assertOk()->assertSee('3 lisensi dibuat')->assertSee($keys[0])->assertSee('0 dari 2')->assertSee('Belum dipakai');

        $this->activate($keys[0], 'pc-1')->assertOk()->assertJsonPath('license.user', ['id' => null, 'name' => 'Budi', 'email' => null])
            ->assertJsonPath('max_devices', 2)->assertJsonPath('license.product.max_devices', 2);
        $this->activate($keys[0], 'pc-2')->assertOk();
        $this->activate($keys[0], 'pc-3')->assertForbidden()->assertJsonPath('error', 'device_limit_exceeded');
        $this->activate($keys[1], 'pc-3')->assertOk();
        $this->postJson('/api/license/validate', ['key' => $keys[2], 'product_slug' => 'produk-lain'])->assertNotFound();
    }

    public function test_validity_starts_when_the_key_is_first_used(): void
    {
        $this->create(['duration' => '1_month']);
        $license = License::sole();
        $this->assertNull($license->expires_at);
        $this->assertFalse($license->isLifetime());

        $this->travelTo('2027-03-10 08:00:00');
        $this->activate($license->key, 'pc-1')->assertOk()->assertJsonPath('license.expires_at', '2027-04-10T08:00:00+00:00')
            ->assertJsonPath('license.assigned_at', '2027-03-10T08:00:00+00:00')->assertJsonPath('license.is_lifetime', false);

        // Pemakaian berikutnya tidak memperpanjang masa berlakunya.
        $this->travelTo('2027-04-10 07:59:00');
        $this->activate($license->key, 'pc-1')->assertOk()->assertJsonPath('license.expires_at', '2027-04-10T08:00:00+00:00');
        $this->travelTo('2027-04-10 08:00:01');
        $this->activate($license->key, 'pc-1')->assertForbidden()->assertJsonPath('error', 'license_expired');
    }

    public function test_every_duration_ends_on_the_right_day(): void
    {
        $this->travelTo('2027-03-10 08:00:00');
        $ends = ['1_day' => '2027-03-11', '7_days' => '2027-03-17', '14_days' => '2027-03-24', '1_month' => '2027-04-10', '3_months' => '2027-06-10',
            '6_months' => '2027-09-10', '1_year' => '2028-03-10', '2_years' => '2029-03-10', 'lifetime' => null];
        $this->assertSame(array_keys($ends), array_keys(License::DURATIONS));

        foreach ($ends as $duration => $end) {
            $this->assertSame($end, License::expiryFor($duration, now())?->toDateString(), $duration);
        }
        $this->assertSame('2027-03-10', now()->toDateString());
    }

    public function test_a_rejected_check_does_not_start_the_validity(): void
    {
        $this->create(['duration' => '7_days']);
        $license = License::sole();

        $this->postJson('/api/license/validate', ['key' => $license->key, 'product_slug' => 'produk-lain'])->assertNotFound();
        $this->assertNull($license->fresh()->assigned_at);

        // Software yang tidak mengirim ID perangkat juga memulai masa berlakunya.
        $this->postJson('/api/license/validate', ['key' => $license->key])->assertOk()->assertJsonPath('license.user.name', 'Pemilik lisensi');
        $this->assertNotNull($license->fresh()->expires_at);
    }

    public function test_admin_can_use_own_keys_instead(): void
    {
        $this->create(['keys' => " KUNCI-SATU \r\n\r\nKUNCI-DUA\nKUNCI-SATU", 'count' => 50])->assertSessionHas('success', '2 lisensi dibuat. 1 kunci dilewati karena sudah ada.')->assertSessionMissing('new_keys');
        $this->assertSame(['KUNCI-SATU', 'KUNCI-DUA'], License::orderBy('id')->pluck('key')->all());
        $this->activate('KUNCI-DUA', 'pc-1')->assertOk();

        $this->create(['keys' => 'KUNCI-SATU'])->assertSessionHasErrors('keys');
        $this->create(['keys' => str_repeat('K', 256)])->assertSessionHasErrors('keys');
        $this->assertSame(2, License::count());
    }

    public function test_wrong_settings_and_other_people_are_refused(): void
    {
        foreach ([['count', 0], ['count', 101], ['device_limit', 0], ['device_limit', 101], ['device_limit', null], ['duration', 'custom'], ['duration', null], ['owner_name', str_repeat('a', 101)]] as [$field, $wrong]) {
            $this->create([$field => $wrong])->assertSessionHasErrors($field);
        }
        $free = $this->makeProduct(['slug' => 'alat-gratis', 'product_type' => 'free']);
        $this->post("/admin/licenses/{$free->id}", $this->form())->assertNotFound();

        $this->actingAs($this->makeUser());
        $this->create()->assertForbidden();
        $this->assertSame(0, License::count());
    }

    public function test_unused_key_can_be_changed(): void
    {
        $this->create(['duration' => '1_month']);
        $license = License::sole();

        // Tanpa pilihan masa berlaku, hanya jumlah PC dan nama yang berubah.
        $this->change($license, ['max_devices' => 5, 'owner_name' => 'Sari'])->assertSessionHas('success');
        $this->assertSame([5, 'Sari', '1_month', null], [$license->fresh()->maxDevices(), $license->fresh()->owner_name, $license->fresh()->duration, $license->fresh()->expires_at]);

        $this->change($license, ['duration_preset' => 'custom'])->assertSessionHasErrors('expires_at');
        $this->change($license, ['duration_preset' => 'custom', 'expires_at' => '2045-01-01T00:00'])->assertSessionHasErrors('expires_at');
        $this->change($license, ['duration_preset' => 'custom', 'expires_at' => '2027-12-31T23:59'])->assertSessionHas('success');
        $this->travelTo('2027-05-01 08:00:00');
        $this->activate($license->key, 'pc-1')->assertOk()->assertJsonPath('license.expires_at', '2027-12-31T23:59:00+00:00');

        // Sesudah dipakai, pilihan durasi dihitung sejak pertama kali dipakai.
        $this->travelTo('2027-05-20 08:00:00');
        $this->change($license, ['duration_preset' => '1_year']);
        $this->assertSame('2028-05-01', $license->fresh()->expires_at->toDateString());
        $this->change($license, ['duration_preset' => 'lifetime']);
        $this->assertTrue($license->fresh()->isLifetime());
    }

    public function test_unused_key_gets_a_new_duration_that_still_waits_for_the_first_use(): void
    {
        $this->create(['duration' => 'lifetime']);
        $license = License::sole();
        $this->assertTrue($license->isLifetime());

        $this->change($license, ['duration_preset' => '7_days']);
        $this->assertSame(['7_days', null], [$license->fresh()->duration, $license->fresh()->expires_at]);
        $this->get($this->page())->assertSee('7 hari')->assertSee('sejak pertama dipakai');

        $this->travelTo('2027-06-01 08:00:00');
        $this->activate($license->key, 'pc-1')->assertOk()->assertJsonPath('license.expires_at', '2027-06-08T08:00:00+00:00');
    }

    public function test_buyer_keys_follow_the_product_until_they_get_their_own_pc_limit(): void
    {
        Http::fake();
        $buyer = $this->makeUser(['name' => 'Pembeli Asli']);
        $order = Order::create(['user_id' => $buyer->id, 'product_id' => $this->product->id, 'amount' => 100000, 'status' => 'paid', 'paid_at' => now()]);
        $this->post("/admin/licenses/assign-order/{$order->id}")->assertSessionHas('success');
        $license = License::sole();

        // Menyimpan angka yang sama dengan produknya tidak memutus kunci dari pengaturan produk. Namanya milik akun pembeli.
        $this->change($license, ['max_devices' => 1, 'owner_name' => 'Nama Lain']);
        $this->assertSame([null, null], [$license->fresh()->max_devices, $license->fresh()->owner_name]);
        $this->put("/admin/licenses/{$this->product->id}/max-devices", ['max_devices' => 2]);
        $this->activate($license->key, 'pc-1')->assertOk()->assertJsonPath('max_devices', 2)->assertJsonPath('license.user.name', 'Pembeli Asli')->assertJsonPath('license.expires_at', null);

        $this->change($license, ['max_devices' => 4]);
        $this->put("/admin/licenses/{$this->product->id}/max-devices", ['max_devices' => 1]);
        $this->activate($license->key, 'pc-2')->assertOk()->assertJsonPath('max_devices', 4);
        $this->actingAs($buyer)->get('/dashboard/licenses')->assertOk()->assertSee('2 / 4');
    }

    public function test_unused_keys_come_first_and_are_counted(): void
    {
        $this->create(['owner_name' => 'Sudah Aktif']);
        $this->activate(License::sole()->key, 'pc-1')->assertOk();
        $this->travel(1)->hours();
        $this->create(['owner_name' => 'Belum Aktif', 'count' => 2]);

        $this->get($this->page())->assertOk()->assertViewHas('availableCount', 2)->assertSeeInOrder(['Belum Aktif', 'Belum Aktif', 'Sudah Aktif']);
        $row = $this->get('/admin/licenses')->assertOk()->viewData('products')->first();
        $this->assertSame([3, 2], [(int) $row->total_licenses, (int) $row->available_licenses]);
    }

    private function form(array $changes = []): array
    {
        return $changes + ['count' => 1, 'device_limit' => 1, 'duration' => 'lifetime', 'owner_name' => null, 'keys' => null];
    }

    private function create(array $changes = [])
    {
        return $this->post($this->page(), $this->form($changes));
    }

    private function change(License $license, array $data)
    {
        return $this->put(route('admin.licenses.update', $license), $data);
    }

    private function page(): string
    {
        return "/admin/licenses/{$this->product->id}";
    }

    private function activate(string $key, string $device)
    {
        return $this->postJson('/api/license/validate', ['key' => $key, 'product_slug' => 'alat-uji', 'device_fingerprint' => $device]);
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
