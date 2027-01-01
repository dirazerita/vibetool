<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductLandingPage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Tombol "Buat ulang dengan AI" di kartu Thumbnail Produk pada formulir admin. */
class ProductThumbnailAiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs($this->makeUser('admin'));
    }

    public function test_ai_draws_the_image_from_the_form_and_it_is_saved_with_the_product(): void
    {
        Setting::set('fal_api_key', 'kunci-uji');
        Http::fake([
            'fal.run/fal-ai/any-llm' => Http::response(['output' => "\n\"Alat Uji\" as glossy 3D letters\n"]),
            'fal.run/*' => Http::response(['images' => [['url' => 'https://gambar.test/hasil.png']]]),
            'gambar.test/*' => Http::response(UploadedFile::fake()->image('hasil.png', 1024, 1024)->getContent()),
        ]);

        $prompt = $this->postJson('/admin/ai-agent/thumbnail-prompt', ['title' => 'Alat Uji', 'description' => 'Mengirim pesan massal', 'note' => 'latar putih'])
            ->assertOk()->json('prompt');
        $path = $this->postJson('/admin/ai-agent/thumbnail', ['prompt' => $prompt])->assertOk()->json('thumbnail_path');

        $sent = Http::recorded()->map(fn (array $pair) => $pair[0]->data()['prompt'] ?? null)->filter()->values()->all();
        $this->assertSame(["Judul produk: Alat Uji\nDeskripsi: Mengirim pesan massal\nArahan pemilik: latar putih", '"Alat Uji" as glossy 3D letters'], $sent);
        Storage::disk('public')->assertExists($path);

        $product = $this->makeProduct();
        $this->put("/admin/products/{$product->id}", ['thumbnail_path' => $path] + $this->form())->assertSessionHasNoErrors();
        $this->assertSame($path, $product->fresh()->thumbnail);

        $this->post('/admin/products', ['title' => 'Alat Baru', 'slug' => 'alat-baru', 'thumbnail_path' => $path] + $this->form())->assertSessionHasNoErrors();
        $this->assertSame($path, Product::where('slug', 'alat-baru')->value('thumbnail'));
    }

    public function test_upload_wins_and_other_paths_are_refused(): void
    {
        $product = $this->makeProduct();
        $save = fn (array $form) => $this->put("/admin/products/{$product->id}", $form + $this->form());

        foreach (['../.env', 'payments/bukti.jpg', 'products/../../.env', 'https://contoh.test/a.png'] as $path) {
            $save(['thumbnail_path' => $path])->assertSessionHasErrors('thumbnail_path');
        }
        $save(['thumbnail_path' => ''])->assertSessionHasNoErrors();
        $this->assertSame('products/lama.png', $product->fresh()->thumbnail);

        $save(['thumbnail_path' => 'products/thumb_ai_1.webp', 'thumbnail' => UploadedFile::fake()->image('unggahan.png')])->assertSessionHasNoErrors();
        $this->assertMatchesRegularExpression('#^products/thumb_[0-9a-f]+\.webp$#', $product->fresh()->thumbnail);
    }

    public function test_ai_landing_page_shows_the_new_image_too(): void
    {
        $product = $this->makeProduct();
        $html = fn (string $image) => "<html><img src=\"https://vibetool.id/storage/products/{$image}\"><img src=\"https://vibetool.id/storage/landing-pages/lain.png\"></html>";
        $page = ProductLandingPage::create(['product_id' => $product->id, 'hero_title' => 'Alat', 'is_published' => true, 'use_full_html' => true, 'full_html' => $html('lama.png'), 'ai_html' => $html('lama.png')]);

        $this->put("/admin/products/{$product->id}", ['thumbnail_path' => 'products/thumb_ai_1.webp'] + $this->form())->assertSessionHasNoErrors();
        $this->assertSame([$html('thumb_ai_1.webp'), $html('thumb_ai_1.webp')], [$page->fresh()->full_html, $page->fresh()->ai_html]);

        // Landing page biasa tidak menyimpan HTML, jadi tetap kosong.
        $page->update(['full_html' => null, 'ai_html' => null]);
        $this->put("/admin/products/{$product->id}", ['thumbnail_path' => 'products/thumb_ai_2.webp'] + $this->form())->assertSessionHasNoErrors();
        $this->assertSame([null, null], [$page->fresh()->full_html, $page->fresh()->ai_html]);
    }

    public function test_button_explains_what_is_missing_and_is_only_for_admin(): void
    {
        $product = $this->makeProduct();
        $this->get("/admin/products/{$product->id}/edit")->assertOk()->assertSee('Buat ulang dengan AI');
        $this->get('/admin/products/create')->assertOk()->assertSee('Buat dengan AI');

        $this->postJson('/admin/ai-agent/thumbnail-prompt', ['title' => ''])->assertStatus(422)->assertJsonPath('message', 'Isi judul produk dulu, supaya AI tahu gambarnya untuk apa.');
        $this->postJson('/admin/ai-agent/thumbnail-prompt', ['title' => 'Alat Uji'])->assertStatus(422)->assertJsonPath('message', 'FAL.AI API Key belum diisi. Isi dulu di Pengaturan, bagian AI Agent.');

        $this->actingAs($this->makeUser('member'))->postJson('/admin/ai-agent/thumbnail-prompt', ['title' => 'Alat Uji'])->assertForbidden();
    }

    private function form(): array
    {
        return ['title' => 'Alat Uji', 'slug' => 'alat-uji', 'price' => 50000, 'product_type' => 'digital', 'file_url' => 'https://contoh.test/alat.zip', 'commission_percent' => 30, 'commission_percent_non_owner' => 15, 'upline_percent' => 10, 'upline_percent_non_owner' => 5, 'is_active' => 1];
    }

    private function makeUser(string $role): User
    {
        return User::factory()->create(['role' => $role, 'status' => 'active', 'can_upload_product' => true]);
    }

    private function makeProduct(): Product
    {
        return Product::create(['thumbnail' => 'products/lama.png', 'creator_share_percent' => 0, 'approval_status' => 'approved'] + $this->form());
    }
}
