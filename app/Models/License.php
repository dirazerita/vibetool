<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class License extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'key',
        'extra_info',
        'order_id',
        'user_id',
        'assigned_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isLifetime(): bool
    {
        return $this->expires_at === null;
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

    /** Sudah ada pemiliknya: pembeli (lewat pesanan) atau pembuat produk. */
    public function isAssigned(): bool
    {
        return $this->order_id !== null || $this->user_id !== null;
    }

    /** Stok kunci yang belum ada pemiliknya. */
    public function scopeAvailable(Builder $query): void
    {
        $query->whereNull('order_id')->whereNull('user_id');
    }

    public function devices(): HasMany
    {
        return $this->hasMany(LicenseDevice::class);
    }
}
