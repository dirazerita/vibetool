<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    private const OLD_SLUGS = 'old_product_slugs';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'compare_at_price',
        'commission_percent',
        'commission_percent_non_owner',
        'upline_percent',
        'upline_percent_non_owner',
        'creator_share_percent',
        'product_type',
        'license_duration',
        'max_devices',
        'webhook_url',
        'webhook_secret',
        'file_path',
        'file_url',
        'thumbnail',
        'is_active',
        'created_by',
        'approval_status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'commission_percent' => 'decimal:2',
            'commission_percent_non_owner' => 'decimal:2',
            'upline_percent' => 'decimal:2',
            'upline_percent_non_owner' => 'decimal:2',
            'creator_share_percent' => 'decimal:2',
            'is_active' => 'boolean',
            'max_devices' => 'integer',
        ];
    }

    /**
     * Apakah user yang diberikan sudah pernah membeli (paid) produk ini,
     * atau merupakan pembuat (creator) produk tersebut.
     *
     * Member yang upload produk otomatis dianggap "owner" -- mereka tidak
     * perlu (dan tidak boleh) membeli produk sendiri.
     *
     * Parameter $asOf opsional: kalau diberikan, fungsi ini menjawab
     * "apakah user sudah punya produk ini PADA waktu tersebut", bukan
     * sekarang. Pakai ini saat menghitung komisi historis supaya tarif
     * komisi tidak naik retroaktif setelah affiliate beli produknya sendiri.
     */
    public function isOwnedBy(?User $user, ?\DateTimeInterface $asOf = null): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->created_by && (int) $this->created_by === (int) $user->id) {
            return true;
        }

        $query = Order::where('user_id', $user->id)
            ->where('product_id', $this->id)
            ->where('status', 'paid');

        if ($asOf !== null) {
            // Hanya hitung pembelian yang sudah dibayar PADA atau SEBELUM
            // waktu referensi. Pakai paid_at (waktu sebenarnya order di-mark
            // paid). Untuk order lama yang belum sempat di-backfill paid_at,
            // fallback ke updated_at. Operator <= dipilih supaya kasus
            // simultan (paid_at == referensi) tetap dihitung sebagai owner.
            $query->where(function ($q) use ($asOf) {
                $q->where('paid_at', '<=', $asOf)
                    ->orWhere(function ($q2) use ($asOf) {
                        $q2->whereNull('paid_at')->where('updated_at', '<=', $asOf);
                    });
            });
        }

        return $query->exists();
    }

    /**
     * Tarif komisi direct (%) yang berlaku untuk user.
     * Cek komisi khusus dulu, lalu fallback ke tarif produk.
     *
     * Parameter $asOf opsional: untuk evaluasi historis. Kalau null,
     * memakai state saat ini (untuk display "komisi kamu sekarang").
     */
    public function commissionPercentFor(?User $user, ?\DateTimeInterface $asOf = null): float
    {
        if ($user) {
            $custom = MemberCommission::where('user_id', $user->id)
                ->where('product_id', $this->id)
                ->first();
            if ($custom && $custom->commission_percent !== null) {
                return (float) $custom->commission_percent;
            }
        }

        if ($this->isOwnedBy($user, $asOf)) {
            return (float) $this->commission_percent;
        }

        return (float) ($this->commission_percent_non_owner ?? $this->commission_percent);
    }

    /**
     * Tarif bonus upline (%) yang berlaku untuk user.
     * Cek komisi khusus dulu, lalu fallback ke tarif produk.
     *
     * Parameter $asOf opsional: untuk evaluasi historis. Kalau null,
     * memakai state saat ini (untuk display "komisi kamu sekarang").
     */
    public function uplinePercentFor(?User $user, ?\DateTimeInterface $asOf = null): float
    {
        if ($user) {
            $custom = MemberCommission::where('user_id', $user->id)
                ->where('product_id', $this->id)
                ->first();
            if ($custom && $custom->upline_percent !== null) {
                return (float) $custom->upline_percent;
            }
        }

        if ($this->isOwnedBy($user, $asOf)) {
            return (float) $this->upline_percent;
        }

        return (float) ($this->upline_percent_non_owner ?? $this->upline_percent);
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });

        static::updated(function (Product $product) {
            if ($product->wasChanged('slug')) {
                Setting::set(self::OLD_SLUGS, json_encode([$product->getOriginal('slug') => $product->id] + self::oldSlugs()));
            }

            // Landing Page AI menulis alamat thumbnail langsung di HTML-nya, jadi gambarnya diganti di sana juga.
            $old = $product->getOriginal('thumbnail');
            if ($old && $product->wasChanged('thumbnail') && $page = $product->landingPage) {
                foreach (['full_html', 'ai_html'] as $column) {
                    if ($page->$column) {
                        $page->$column = str_replace($old, $product->thumbnail, $page->$column);
                    }
                }
                $page->save();
            }
        });
    }

    /** Slug lama => id produknya. */
    private static function oldSlugs(): array
    {
        return (array) json_decode(Setting::get(self::OLD_SLUGS, '{}'), true);
    }

    /**
     * Slug yang berlaku sekarang untuk setiap slug yang diberikan: [diberikan => sekarang].
     * Slug lama tetap dikenali, supaya link dan software yang sudah beredar tidak putus saat slug diganti.
     */
    public static function currentSlugs(array $slugs): array
    {
        $old = self::oldSlugs();
        $products = static::whereIn('slug', $slugs)
            ->orWhereIn('id', array_intersect_key($old, array_flip($slugs)))
            ->pluck('slug', 'id')
            ->all();

        $current = [];
        foreach ($slugs as $slug) {
            $current[$slug] = in_array($slug, $products, true) ? $slug : ($products[$old[$slug] ?? 0] ?? $slug);
        }

        return $current;
    }

    public static function currentSlug(string $slug): string
    {
        return static::currentSlugs([$slug])[$slug];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }

    public function webhookDeliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class);
    }

    public function isSoftware(): bool
    {
        return $this->product_type === 'software';
    }

    public function isFree(): bool
    {
        return $this->product_type === 'free';
    }

    public function requiresPayment(): bool
    {
        return ! $this->isFree();
    }

    public function coupons(): BelongsToMany
    {
        return $this->belongsToMany(Coupon::class, 'coupon_products')->withPivot('created_at');
    }

    public function landingPage(): HasOne
    {
        return $this->hasOne(ProductLandingPage::class);
    }

    public function landingPageImages(): HasMany
    {
        return $this->hasMany(LandingPageImage::class)->orderBy('sort_order');
    }

    public function landingPageTestimonials(): HasMany
    {
        return $this->hasMany(LandingPageTestimonial::class)->orderBy('sort_order');
    }

    public function videoTutorials(): HasMany
    {
        return $this->hasMany(VideoTutorial::class)->orderBy('sort_order');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ProductPackage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activePackages(): HasMany
    {
        return $this->hasMany(ProductPackage::class)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function hasPackages(): bool
    {
        return $this->activePackages()->exists();
    }

    /**
     * Harga paket termurah yang aktif, atau price kalau tidak ada paket.
     */
    public function startingPrice(): float
    {
        $min = $this->activePackages()->min('price');

        return $min !== null ? (float) $min : (float) $this->price;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    public function isMemberSubmitted(): bool
    {
        return $this->created_by !== null;
    }
}
