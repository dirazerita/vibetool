<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class License extends Model
{
    use HasFactory;

    /** Pilihan masa berlaku untuk kunci yang dibuat admin. */
    public const DURATIONS = [
        '1_day' => '1 hari',
        '7_days' => '7 hari',
        '14_days' => '14 hari',
        '1_month' => '1 bulan',
        '3_months' => '3 bulan',
        '6_months' => '6 bulan',
        '1_year' => '1 tahun',
        '2_years' => '2 tahun',
        'lifetime' => 'Lifetime',
    ];

    protected $fillable = [
        'product_id',
        'key',
        'extra_info',
        'order_id',
        'user_id',
        'owner_name',
        'max_devices',
        'duration',
        'assigned_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'max_devices' => 'integer',
            'assigned_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /** Kunci acak yang belum ada di produk itu. */
    public static function newKey(int $productId): string
    {
        do {
            $key = strtoupper(
                Str::random(4).'-'.Str::random(4).'-'.Str::random(4).'-'.Str::random(4)
            );
        } while (self::where('product_id', $productId)->where('key', $key)->exists());

        return $key;
    }

    /** Tanggal berakhir untuk durasi seperti '6_months' atau '7_days'. Null berarti selamanya. */
    public static function expiryFor(string $duration, CarbonInterface $from): ?CarbonInterface
    {
        [$amount, $unit] = explode('_', $duration) + [1 => null];

        return $unit ? $from->copy()->add((int) $amount, $unit) : null;
    }

    /** Batas PC kunci ini: pengaturannya sendiri, atau pengaturan produknya. */
    public function maxDevices(): int
    {
        return max(1, (int) ($this->max_devices ?? $this->product?->max_devices ?? 1));
    }

    /** Kunci buatan admin yang belum pernah dipakai. Masa berlakunya baru dihitung saat pertama kali dipakai. */
    public function isWaiting(): bool
    {
        return $this->duration !== null && $this->assigned_at === null;
    }

    /** Dipanggil setiap kali software memeriksa kunci ini dan diterima. */
    public function markUsed(): void
    {
        if ($this->isWaiting()) {
            $this->update(['assigned_at' => now(), 'expires_at' => $this->expires_at ?? self::expiryFor($this->duration, now())]);
        }
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isLifetime(): bool
    {
        return $this->expires_at === null && (! $this->isWaiting() || $this->duration === 'lifetime');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Milik pembeli atau pembuat produk, atau kunci buatan admin yang sudah dipakai. */
    public function isAssigned(): bool
    {
        return $this->order_id !== null || $this->user_id !== null || $this->assigned_at !== null;
    }

    /** Kunci yang belum dipakai dan belum ada pemiliknya. */
    public function scopeAvailable(Builder $query): void
    {
        $query->whereNull('order_id')->whereNull('user_id')->whereNull('assigned_at');
    }

    /** Kunci yang diterima software: milik pembeli, buatan admin, atau milik pembuat produk untuk menguji software-nya sendiri. */
    public function scopeUsable(Builder $query): void
    {
        $query->where(fn ($q) => $q->whereNotNull('order_id')
            ->orWhereNotNull('duration')
            ->orWhereHas('product', fn ($p) => $p->whereColumn('products.created_by', 'licenses.user_id')));
    }

    public function devices(): HasMany
    {
        return $this->hasMany(LicenseDevice::class);
    }
}
