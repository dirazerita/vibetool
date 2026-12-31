@extends('layouts.dashboard')
@section('title', 'Produk')

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    $pct = fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.') . '%';
    $durations = ['1_month' => '1 Bulan', '6_months' => '6 Bulan', '1_year' => '1 Tahun', 'lifetime' => 'Lifetime'];
@endphp
<div class="dk-head">
    <div>
        <h1>Produk</h1>
        <p>Salin link afiliasi produk, bagikan, dan dapatkan komisi dari setiap penjualan.</p>
    </div>
</div>

<div class="dk-cards">
    @foreach($products as $product)
        @php
            $affiliateLink = url('/p/' . $product->slug . '?ref=' . $user->referral_code);
            $status = $purchaseStatus[$product->id] ?? null;
            $alreadyPaid = $status['paid'] ?? false;
            $pendingOrder = $status['pending_order'] ?? null;
            // Komisi khusus per-produk yang di-set admin untuk member ini (kalau ada).
            // Prioritas mengikuti Product::commissionPercentFor(): custom > owner > non-owner,
            // supaya tampilan konsisten dengan tarif yang benar-benar dibayar.
            $customCommission = $memberCommissions[$product->id] ?? null;
            $hasCustomCommission = $customCommission && $customCommission->commission_percent !== null;
            $hasCustomUpline = $customCommission && $customCommission->upline_percent !== null;
            $commissionPercent = $hasCustomCommission
                ? (float) $customCommission->commission_percent
                : ($alreadyPaid ? (float) $product->commission_percent : (float) ($product->commission_percent_non_owner ?? $product->commission_percent));
            $uplinePercent = $hasCustomUpline
                ? (float) $customCommission->upline_percent
                : ($alreadyPaid ? (float) $product->upline_percent : (float) ($product->upline_percent_non_owner ?? $product->upline_percent));
            // Kupon efektif untuk kartu ini: kupon milik member sendiri diutamakan,
            // fallback ke kupon upline (lihat ProductController). Komisi & harga
            // dihitung dari harga SETELAH diskon kupon — konsisten dengan komisi
            // yang benar-benar dibayar (OrderPaymentService pakai order.amount
            // yang sudah didiskon, dan checkout auto-apply kupon upline).
            $cardCoupon = $cardCoupons[$product->id] ?? null;
            $appliedCoupon = $cardCoupon['coupon'] ?? null;
            $couponSource = $cardCoupon['source'] ?? null;
            $couponUplineName = $cardCoupon['upline_name'] ?? null;
            $couponDiscount = $appliedCoupon ? (float) $appliedCoupon->calculateDiscount((float) $product->price) : 0.0;
            $commissionBasePrice = max(0, (float) $product->price - $couponDiscount);
            $priceAfterCoupon = $commissionBasePrice;
            $commissionAmount = $commissionBasePrice * $commissionPercent / 100;
            $uplineAmount = $commissionBasePrice * $uplinePercent / 100;
            $isMyProduct = $product->created_by && (int) $product->created_by === (int) $user->id;
            $creatorSharePercent = (float) ($product->creator_share_percent ?? 0);
            $creatorShareAmount = $commissionBasePrice * $creatorSharePercent / 100;
            $productPackages = $product->activePackages;
            $productHasPackages = $productPackages->isNotEmpty();
            $startingPrice = $productHasPackages ? (float) $productPackages->min('price') : (float) $product->price;
            $cardCompareAt = ! $productHasPackages && $product->compare_at_price !== null && (float) $product->compare_at_price > (float) $product->price
                ? (float) $product->compare_at_price
                : null;
            $couponCuts = $appliedCoupon && ! $productHasPackages && $couponDiscount > 0;
        @endphp
        <x-product-card :product="$product">
            @if($isMyProduct || $alreadyPaid || $couponCuts)
                <x-slot:badges>
                    @if($isMyProduct)
                        <span class="dk-badge dk-badge--violet">Produk Saya</span>
                    @elseif($alreadyPaid)
                        <span class="dk-badge dk-badge--green">{{ $product->isFree() ? 'Sudah Diklaim' : 'Sudah Dibeli' }}</span>
                    @endif
                    @if($couponCuts)<span class="dk-badge dk-badge--lime">Kupon {{ $appliedCoupon->code }}</span>@endif
                </x-slot>
            @endif

            @if($product->isFree())
                <div>
                    <p class="dk-price"><strong>GRATIS</strong></p>
                    <p class="dk-hint">Klaim langsung, lalu login ke software pakai email dan password akun VibeTool.Id kamu.</p>
                </div>
            @else
                <div>
                    <p class="dk-price">
                        @if($productHasPackages)<small>Mulai</small>@endif
                        <strong>{{ $rp($couponCuts ? $priceAfterCoupon : $startingPrice) }}</strong>
                        @if($couponCuts)<s>{{ $rp($product->price) }}</s>@endif
                        @if($cardCompareAt !== null)<s>{{ $rp($cardCompareAt) }}</s>@endif
                    </p>
                    @if($couponCuts)
                        <p class="dk-hint dk-pos">{{ $couponSource === 'upline' ? 'Harga spesial dari kupon upline kamu' . ($couponUplineName ? ' (' . $couponUplineName . ')' : '') . ', otomatis dipakai saat checkout.' : 'Kuponmu otomatis dipakai saat kamu checkout.' }}</p>
                    @endif
                </div>

                <dl class="dk-rows">
                    <div>
                        <dt>Komisi kamu ({{ $pct($commissionPercent) }})<small>per penjualan</small></dt>
                        <dd class="dk-pos">{{ $rp($commissionAmount) }}</dd>
                    </div>
                    <div>
                        <dt>Bonus upline<small>per penjualan downline</small></dt>
                        <dd>{{ $rp($uplineAmount) }}</dd>
                    </div>
                    @if($isMyProduct)
                        <div>
                            <dt>Bagian Pembuat{{ $creatorSharePercent > 0 ? ' (' . $pct($creatorSharePercent) . ')' : '' }}<small>{{ $creatorSharePercent > 0 ? 'per penjualan' : 'belum diatur admin' }}</small></dt>
                            <dd>{{ $creatorSharePercent > 0 ? $rp($creatorShareAmount) : '-' }}</dd>
                        </div>
                    @endif
                </dl>

                @if($couponDiscount > 0)
                    <p class="dk-hint">Dihitung dari harga setelah diskon kupon: <span class="dk-num">{{ $rp($commissionBasePrice) }}</span></p>
                @endif
                @if(!$alreadyPaid && !$isMyProduct && !$hasCustomCommission && ($product->commission_percent_non_owner ?? $product->commission_percent) != $product->commission_percent)
                    <p class="dk-hint dk-warn">Beli produk ini untuk dapat komisi lebih besar ({{ $pct($product->commission_percent) }})</p>
                @endif
            @endif

            <x-slot:actions>
                @if($isMyProduct)
                    {{-- Produk sendiri tidak perlu dibeli. --}}
                @elseif($alreadyPaid)
                    <a href="{{ route('dashboard.purchases') }}" class="dk-btn dk-btn-outline"><x-icon name="download"/>Akses di Pembelian Saya</a>
                @elseif($pendingOrder)
                    <a href="{{ route('checkout.manual', $pendingOrder->id) }}" class="dk-btn dk-btn-warning"><x-icon name="card"/>{{ $pendingOrder->payment_proof ? 'Menunggu Konfirmasi Admin' : 'Lanjutkan Pembayaran' }}</a>
                @elseif($product->isFree())
                    <form method="POST" action="{{ route('free.claim', $product->slug) }}">
                        @csrf
                        <button type="submit" class="dk-btn dk-btn-lime w-full">Dapatkan Gratis</button>
                    </form>
                @elseif($productHasPackages)
                    <button type="button" data-open="paket-{{ $product->id }}" class="dk-btn dk-btn-lime">Pilih Paket</button>
                @else
                    <a href="{{ route('checkout', $product->slug) }}" class="dk-btn dk-btn-lime">Beli Sekarang</a>
                @endif
                <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $affiliateLink }}"><x-icon name="copy"/><span>Salin Link Afiliasi</span></button>
                <a href="{{ $affiliateLink }}" target="_blank" class="dk-btn dk-btn-soft">Lihat Landing Page</a>
            </x-slot>
        </x-product-card>

        @if($productHasPackages && ! $isMyProduct && ! $alreadyPaid && ! $pendingOrder)
            <div class="vt-modal" id="paket-{{ $product->id }}" role="dialog" aria-modal="true" aria-labelledby="paket-judul-{{ $product->id }}" hidden>
                <div class="vt-tile vt-modal-box">
                    <h2 class="dk-tile-title mb-4" id="paket-judul-{{ $product->id }}">Pilih paket {{ $product->title }}</h2>
                    <div class="grid gap-2">
                        @foreach($productPackages as $pkg)
                            <a href="{{ route('checkout', $product->slug) }}?package_id={{ $pkg->id }}" class="dk-option">
                                <span>{{ $pkg->displayLabel() }}<small>Durasi: {{ $durations[$pkg->duration_type] ?? $pkg->duration_type }}</small></span>
                                <span class="text-right font-bold whitespace-nowrap">
                                    {{ $rp($pkg->price) }}
                                    @if($pkg->compare_at_price !== null && (float) $pkg->compare_at_price > (float) $pkg->price)<small><s>{{ $rp($pkg->compare_at_price) }}</s></small>@endif
                                </span>
                            </a>
                        @endforeach
                    </div>
                    <button type="button" class="dk-btn dk-btn-soft w-full mt-4" data-close>Tutup</button>
                </div>
            </div>
        @endif
    @endforeach
</div>

@php
    $showUpline = $user->upline && $user->upline->show_upline_info;
    $registerLink = url('/register?ref=' . $user->referral_code);
@endphp
<div class="dk-bento mt-4">
    @if(count($promoProducts) > 0)
        <section class="dk-card dk-pad">
            <h2 class="dk-tile-title">Link Promosi Saya (dengan Kupon)</h2>
            <p class="dk-hint mb-4">Bagikan link ini, kupon otomatis diterapkan saat calon pembeli checkout.</p>
            <div class="grid gap-4">
                @foreach($promoProducts as $promo)
                    @php
                        $promoLink = url('/p/' . $promo['product']->slug . '?ref=' . $user->referral_code);
                        $discountLabel = $promo['coupon']->discount_type === 'percent' ? $promo['coupon']->discount_value . '%' : $rp($promo['coupon']->discount_value);
                    @endphp
                    <div class="dk-promo-link">
                        <div>
                            <p class="font-semibold">{{ $promo['product']->title }}</p>
                            <p class="dk-meta">Kupon {{ $promo['coupon']->code }}, diskon {{ $discountLabel }}</p>
                        </div>
                        <div class="dk-copy">
                            <code>{{ $promoLink }}</code>
                            <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $promoLink }}"><x-icon name="copy"/><span>Salin</span></button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($showUpline)
        @php $uplineWa = \App\Helpers\PhoneNumber::normalize($user->upline->whatsapp_number ?? null); @endphp
        <section class="dk-card dk-pad c-5 flex flex-col justify-between gap-5">
            <div>
                <h2 class="dk-tile-title mb-4">Upline kamu</h2>
                <div class="dk-person">
                    <span class="dk-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->upline->name, 0, 1)) }}</span>
                    <div>
                        <strong>{{ $user->upline->name }}</strong>
                        <small>{{ $user->upline->email }}</small>
                        @if($user->upline->whatsapp_number)<small>{{ $user->upline->whatsapp_number }}</small>@endif
                    </div>
                </div>
            </div>
            @if($uplineWa)
                <a href="https://wa.me/{{ $uplineWa }}" target="_blank" rel="noopener" class="dk-btn dk-btn-outline"><x-icon name="chat"/>Hubungi Upline</a>
            @endif
        </section>
    @endif

    <section class="dk-card dk-pad {{ $showUpline ? 'c-7' : '' }} flex flex-col justify-between gap-5">
        <div>
            <h2 class="dk-tile-title mb-4">Downline kamu ({{ $downlines->count() }} orang)</h2>
            @if($downlines->isNotEmpty())
                <div class="dk-tags">
                    @foreach($downlines->take(5) as $downline)
                        <span class="dk-badge">{{ $downline->name }}</span>
                    @endforeach
                    @if($downlines->count() > 5)<a href="{{ route('dashboard.team') }}" class="dk-badge">+{{ $downlines->count() - 5 }} lainnya</a>@endif
                </div>
            @else
                <p class="dk-hint">Belum ada downline. Ajak teman bergabung lewat link di bawah.</p>
            @endif
        </div>
        <div>
            <p class="dk-label">Link ajak teman</p>
            <div class="dk-copy">
                <code>{{ $registerLink }}</code>
                <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $registerLink }}"><x-icon name="copy"/><span>Salin</span></button>
            </div>
        </div>
    </section>
</div>
@endsection
