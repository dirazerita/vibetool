<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageResizer
{
    private static function manager(): ImageManager
    {
        return new ImageManager(new Driver());
    }

    /**
     * Compress & resize a product thumbnail: scale down to max 600x600
     * (keep aspect ratio, no upscaling), save as WebP (preserves transparency,
     * smaller than PNG/JPEG). Falls back to raw store if processing fails.
     */
    public static function resizeThumbnail(UploadedFile $file, string $directory = 'products'): string
    {
        try {
            $image = self::manager()->read($file->getPathname());
            $image->scaleDown(600, 600);

            $filename = uniqid('thumb_') . '.webp';
            $path = $directory . '/' . $filename;

            Storage::disk('public')->put($path, $image->toWebp(82)->toString());

            return $path;
        } catch (\Throwable $e) {
            Log::warning('ImageResizer::resizeThumbnail failed, storing raw: ' . $e->getMessage());

            return $file->store($directory, 'public');
        }
    }

    /**
     * Same as resizeThumbnail but for raw image bytes (e.g. downloaded from
     * an image-generation API). Throws on invalid image data.
     */
    public static function resizeThumbnailFromBytes(string $bytes, string $directory = 'products'): string
    {
        $image = self::manager()->read($bytes);
        $image->scaleDown(600, 600);

        $filename = uniqid('thumb_ai_') . '.webp';
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $image->toWebp(82)->toString());

        return $path;
    }

    /**
     * Compress a payment-proof screenshot: scale down to max 1600x1600
     * (keep aspect ratio, no upscaling), save as JPEG 80%.
     * Falls back to raw store if processing fails.
     */
    public static function resizeProof(UploadedFile $file, string $directory): string
    {
        try {
            $image = self::manager()->read($file->getPathname());
            $image->scaleDown(1600, 1600);

            $filename = uniqid('proof_') . '.jpg';
            $path = $directory . '/' . $filename;

            Storage::disk('public')->put($path, $image->toJpeg(80)->toString());

            return $path;
        } catch (\Throwable $e) {
            Log::warning('ImageResizer::resizeProof failed, storing raw: ' . $e->getMessage());

            return $file->store($directory, 'public');
        }
    }

    /**
     * Scale hero image down to max 1400x1400 without cropping, save as JPEG 85%.
     * The product page shows it whole inside a wide frame.
     */
    public static function resizeHero(UploadedFile $file, string $directory = 'landing-pages'): string
    {
        $image = self::manager()->read($file->getPathname());
        $image->scaleDown(1400, 1400);

        $filename = uniqid('hero_') . '.jpg';
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $image->toJpeg(85)->toString());

        return $path;
    }

    /**
     * Resize gallery image to max 800x600, keep aspect ratio, save as JPEG 85%.
     */
    public static function resizeGallery(UploadedFile $file, string $directory = 'landing-pages/gallery'): string
    {
        $image = self::manager()->read($file->getPathname());
        $image->scaleDown(800, 600);

        $filename = uniqid('gallery_') . '.jpg';
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $image->toJpeg(85)->toString());

        return $path;
    }

    /**
     * Resize & crop avatar to 200x200 (square), save as JPEG 85%.
     */
    public static function resizeAvatar(UploadedFile $file, string $directory = 'landing-pages/avatars'): string
    {
        $image = self::manager()->read($file->getPathname());
        $image->cover(200, 200);

        $filename = uniqid('avatar_') . '.jpg';
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $image->toJpeg(85)->toString());

        return $path;
    }
}
