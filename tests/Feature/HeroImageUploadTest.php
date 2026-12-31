<?php

namespace Tests\Feature;

use App\Helpers\ImageResizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroImageUploadTest extends TestCase
{
    /** Dulu gambar persegi dipangkas menjadi 1200x630, sehingga tulisan di dalamnya terpotong. */
    public function test_hero_image_keeps_its_shape_and_is_only_scaled_down(): void
    {
        Storage::fake('public');

        $square = ImageResizer::resizeHero(UploadedFile::fake()->image('persegi.png', 2000, 2000));
        $small = ImageResizer::resizeHero(UploadedFile::fake()->image('kecil.png', 900, 700));

        $this->assertSame([1400, 1400], array_slice(getimagesize(Storage::disk('public')->path($square)), 0, 2));
        $this->assertSame([900, 700], array_slice(getimagesize(Storage::disk('public')->path($small)), 0, 2));
    }
}
