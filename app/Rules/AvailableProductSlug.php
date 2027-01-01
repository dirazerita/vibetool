<?php

namespace App\Rules;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Slug produk tidak boleh milik produk lain, termasuk slug lamanya yang masih dikenali. */
class AvailableProductSlug implements ValidationRule
{
    public function __construct(private readonly ?Product $product = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $owner = Product::where('slug', Product::currentSlug($value))->first();

        if ($owner && ! $owner->is($this->product)) {
            $fail('Slug ini sudah dipakai produk lain.');
        }
    }
}
