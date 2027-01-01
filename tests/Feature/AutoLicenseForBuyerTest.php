<?php

namespace Tests\Feature;

use App\Models\Commission;
use App\Models\License;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\OrderPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Tests\TestCase;

/**
 * Setiap pembeli otomatis mendapat kunci begitu pesanannya lunas, lewat cara bayar apa pun,
 * tanpa dibuatkan admin. Notifikasi pembayaran palsu tidak menghasilkan kunci.
 */
class AutoLicenseForBuyerTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Sleep::fake();
        $this->product = Product::create([
            'title' => 'Alat Uji', 'slug' => 'alat-uji', 'price' => 100000, 'product_type' => 'software', 'license_duration' => '1_year', 'max_devices' => 2,
            'commission_percent' => 30, 'commission_percent_non_owner' => 30, 'upline_percent' => 10, 'upline_percent_non_owner' => 10, 'creator_share_percent' => 0,
            'is_active' => true, 'approval_status' => 'approved',
        ]);
        // Baru daftar, jadi akunnya belum diaktifkan admin.
        $this->buyer = User::factory()->create(['status' => 'pending']);
    }

    public function test_confirming_a_transfer_gives_the_buyer_a_working_key(): void
    {
        $order = $this->buy('manual');
        $this->assertSame(0, License::count());

        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $this->get('/admin/orders')->assertOk()->assertSee('Pembeli langsung mendapat kunci lisensi.');
        $this->post("/admin/orders/{$order->id}/mark-paid")
            ->assertSessionHas('success', fn (string $message) => str_ends_with($message, 'Kunci lisensi sudah diberikan ke pembeli.'));

        $this->assertBuyerHasWorkingKey($order);
        $this->get("/checkout/manual/{$order->id}")->assertOk()->assertSee('Lisensi Saya');
    }

    public function test_confirming_in_telegram_gives_the_buyer_a_working_key(): void
    {
        Http::fake(['https://api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 7]])]);
        foreach (['telegram_enabled' => '1', 'telegram_bot_token' => 'bot-uji', 'telegram_chat_id' => '123', 'telegram_webhook_secret' => 'rahasia'] as $key => $value) {
            Setting::set($key, $value);
        }
        $order = $this->buy('manual');

        $this->postJson('/webhook/telegram/rahasia', ['callback_query' => [
            'id' => '1', 'data' => "mark_paid:{$order->id}", 'message' => ['message_id' => 7, 'chat' => ['id' => 123], 'text' => 'Pesanan Baru'],
        ]])->assertOk();

        $this->assertBuyerHasWorkingKey($order);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'editMessageText') && str_contains($request['text'], 'Kunci lisensi sudah diberikan ke pembeli.'));
    }

    public function test_pakasir_payment_gives_the_buyer_a_working_key(): void
    {
        // Server Pakasir sempat sibuk: pertanyaan pertama gagal, yang kedua dijawab.
        Http::fake(['https://app.pakasir.com/*' => Http::sequence()->push('', 503)->push(['transaction' => ['status' => 'completed']])]);
        $order = $this->buy('pakasir');
        $this->get("/checkout/success/{$order->id}")->assertOk()->assertSee('Menunggu konfirmasi pembayaran')->assertDontSee('Lihat Lisensi');

        $this->pakasirNotice($order, 100000)->assertOk();

        $this->assertBuyerHasWorkingKey($order);
        $this->get("/checkout/success/{$order->id}")->assertOk()->assertSee('Lihat Lisensi');
    }

    public function test_xendit_payment_gives_the_buyer_a_working_key(): void
    {
        config(['services.xendit.secret_key' => 'kunci-uji', 'services.xendit.webhook_token' => 'token-uji']);
        Http::fake(['https://api.xendit.co/*' => Http::response(['id' => 'inv-1', 'invoice_url' => 'https://checkout.xendit.co/inv-1'])]);
        $order = $this->buy('xendit');

        $this->postJson('/webhook/xendit', ['external_id' => "ORDER-{$order->id}", 'status' => 'PAID'], ['x-callback-token' => 'token-uji'])->assertOk();

        $this->assertBuyerHasWorkingKey($order);
    }

    public function test_forged_payment_notices_give_no_key(): void
    {
        $order = $this->buy('manual');
        $xendit = ['external_id' => "ORDER-{$order->id}", 'status' => 'PAID'];

        // Pakasir dan Xendit belum disetel.
        $this->pakasirNotice($order, 100000, '')->assertForbidden();
        $this->postJson('/webhook/xendit', $xendit)->assertForbidden();

        // Sudah disetel, tetapi pengirimnya bukan mereka, belum ada uang masuk, atau bayarnya kurang.
        config(['services.xendit.webhook_token' => 'token-uji']);
        $this->postJson('/webhook/xendit', $xendit, ['x-callback-token' => 'tebakan'])->assertForbidden();
        $this->usePakasir();
        $this->pakasirNotice($order, 100000, 'proyek-lain')->assertForbidden();
        $received = 0;
        Http::fake(['https://app.pakasir.com/*' => function ($request) use (&$received) {
            return (int) $request['amount'] === $received ? Http::response(['transaction' => ['status' => 'completed']]) : Http::response(['message' => 'Not found'], 404);
        }]);
        $this->pakasirNotice($order, 100000)->assertUnprocessable();
        $received = 500;
        $this->pakasirNotice($order, 500)->assertUnprocessable();

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, License::count());
    }

    public function test_a_payment_handled_twice_gives_one_key_and_one_commission(): void
    {
        $affiliate = User::factory()->create(['status' => 'active']);
        $id = $this->buy('manual')->id;
        Order::whereKey($id)->update(['affiliate_id' => $affiliate->id]);

        // Klik ganda: dua permintaan sama-sama membaca pesanan saat statusnya masih menunggu.
        [$first, $second] = [Order::find($id), Order::find($id)];
        app(OrderPaymentService::class)->markAsPaid($first);
        app(OrderPaymentService::class)->markAsPaid($second);

        $this->assertSame('paid', $second->status);
        $this->assertSame(1, License::count());
        $this->assertSame(1, Commission::count());
        $this->assertEquals(30000, $affiliate->fresh()->balance);
    }

    public function test_payment_result_page_is_only_for_the_buyer(): void
    {
        $order = $this->buy('pakasir');
        app(OrderPaymentService::class)->markAsPaid($order);

        $this->actingAs(User::factory()->create(['status' => 'active']))->get("/checkout/success/{$order->id}")->assertForbidden();
    }

    private function buy(string $method): Order
    {
        Setting::set('manual_payment_enabled', $method === 'manual' ? '1' : '0');
        if ($method === 'pakasir') {
            $this->usePakasir();
        }
        $this->actingAs($this->buyer)->post('/checkout/alat-uji')->assertRedirect();

        $order = Order::sole();
        $this->assertSame([$method, 'pending'], [$order->payment_method, $order->status]);

        return $order;
    }

    private function usePakasir(): void
    {
        Setting::set('pakasir_enabled', '1');
        Setting::set('pakasir_slug', 'proyek-uji');
        Setting::set('pakasir_api_key', 'kunci-uji');
    }

    private function pakasirNotice(Order $order, int $amount, string $project = 'proyek-uji')
    {
        return $this->postJson('/webhook/pakasir', ['order_id' => "ORDER-{$order->id}", 'status' => 'completed', 'amount' => $amount, 'project' => $project]);
    }

    private function assertBuyerHasWorkingKey(Order $order): void
    {
        $this->assertSame('paid', $order->fresh()->status);
        $license = License::sole();
        $this->assertSame([$order->id, $this->buyer->id], [$license->order_id, $license->user_id]);
        $this->assertSame(now()->addYear()->toDateString(), $license->expires_at->toDateString());

        $this->actingAs($this->buyer->fresh())->get('/dashboard/licenses')->assertOk()->assertSee($license->key);
        $this->postJson('/api/license/validate', ['key' => $license->key, 'product_slug' => 'alat-uji', 'device_fingerprint' => 'pc-1'])
            ->assertOk()->assertJsonPath('valid', true)->assertJsonPath('max_devices', 2);
    }
}
