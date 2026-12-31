<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tombol "Generate Lisensi" untuk pesanan lunas yang belum punya kunci,
 * misalnya karena produknya baru diubah ke tipe Software setelah terjual.
 */
class AdminGenerateLicenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_license_follows_the_package_the_buyer_paid_for(): void
    {
        $product = $this->makeProduct('lifetime');
        $package = $product->packages()->create(['label' => 'Paket 1 Bulan', 'duration_type' => '1_month', 'price' => 50000, 'is_active' => true]);
        $order = $this->makePaidOrder($product, $package->id);

        $this->generate($order)->assertSessionHas('success');

        $license = License::where('order_id', $order->id)->sole();
        $this->assertSame((int) $order->user_id, (int) $license->user_id);
        $this->assertSame(now()->addMonth()->toDateString(), $license->expires_at?->toDateString());
    }

    public function test_generated_license_uses_the_product_duration_without_a_package(): void
    {
        $order = $this->makePaidOrder($this->makeProduct('1_year'));

        $this->generate($order)->assertSessionHas('success');

        $this->assertSame(now()->addYear()->toDateString(), License::where('order_id', $order->id)->sole()->expires_at->toDateString());
    }

    public function test_generate_is_refused_for_unpaid_orders_and_orders_that_have_a_license(): void
    {
        $product = $this->makeProduct('lifetime');
        $paid = $this->makePaidOrder($product);
        $unpaid = $this->makePaidOrder($product);
        $unpaid->update(['status' => 'pending']);

        $this->generate($paid);
        $this->generate($paid)->assertSessionHasErrors('order');
        $this->generate($unpaid)->assertSessionHasErrors('order');

        $this->assertSame(1, License::count());
    }

    private function generate(Order $order)
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        return $this->actingAs($admin)->post('/admin/licenses/assign-order/'.$order->id);
    }

    private function makeProduct(string $duration): Product
    {
        return Product::create([
            'title' => 'Software '.uniqid(), 'slug' => 'software-'.uniqid(), 'price' => 100000, 'product_type' => 'software', 'license_duration' => $duration,
            'commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'creator_share_percent' => 0,
            'is_active' => true, 'approval_status' => 'approved',
        ]);
    }

    private function makePaidOrder(Product $product, ?int $packageId = null): Order
    {
        return Order::create([
            'user_id' => User::factory()->create(['status' => 'active'])->id, 'product_id' => $product->id, 'package_id' => $packageId,
            'amount' => 100000, 'status' => 'paid', 'paid_at' => now(),
        ]);
    }
}
