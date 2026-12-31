{{-- Satu kupon. $plain: true untuk kupon umum. Warna lime hanya untuk kupon khusus yang masih aktif. --}}
@php
    $percent = $coupon->discount_type === 'percent';
    $expired = $coupon->expired_at && $coupon->expired_at->isPast();
    $usedUp = $coupon->max_uses && $coupon->used_count >= $coupon->max_uses;
    [$state, $tone] = match (true) {
        $coupon->is_active && ! $expired && ! $usedUp => ['Aktif', 'green'],
        $expired => ['Kedaluwarsa', 'red'],
        (bool) $usedUp => ['Kuota Habis', 'amber'],
        default => ['Nonaktif', 'amber'],
    };
@endphp
<article class="dk-card dk-coupon">
    <div class="dk-coupon-stub {{ $plain || $state !== 'Aktif' ? 'is-plain' : '' }}">
        <p>Diskon<strong class="{{ $percent ? '' : 'is-rp' }}">{{ $percent ? rtrim(rtrim(number_format($coupon->discount_value, 2, '.', ''), '0'), '.') . '%' : 'Rp ' . number_format($coupon->discount_value, 0, ',', '.') }}</strong></p>
        <div>
            <p class="dk-coupon-code">{{ $coupon->code }}</p>
            <button type="button" class="dk-btn dk-btn-primary dk-btn-sm" data-copy="{{ $coupon->code }}"><x-icon name="copy"/><span>Salin kode</span></button>
        </div>
    </div>
    <div class="dk-coupon-info">
        <div class="dk-row-between">
            <h3 class="dk-tile-title">{{ $coupon->name }}</h3>
            <span class="dk-badge dk-badge--{{ $tone }}">{{ $state }}</span>
        </div>
        <dl class="dk-rows">
            <div><dt>Berlaku hingga</dt><dd>{{ $coupon->expired_at ? $coupon->expired_at->format('d M Y') : 'Tidak terbatas' }}</dd></div>
            <div><dt>Penggunaan</dt><dd>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / ' . $coupon->max_uses : '' }}</dd></div>
            @if($coupon->min_purchase > 0)
                <div><dt>Min. pembelian</dt><dd>Rp {{ number_format($coupon->min_purchase, 0, ',', '.') }}</dd></div>
            @endif
        </dl>
        <div>
            <p class="dk-meta mb-1.5">Berlaku untuk</p>
            <div class="dk-tags">
                @forelse($coupon->products as $product)
                    <span class="dk-badge">{{ $product->title }}</span>
                @empty
                    <span class="dk-badge">Semua produk</span>
                @endforelse
            </div>
        </div>
    </div>
</article>
