@extends('layouts.public')
@section('title', 'Checkout - ' . $product->title)

@php
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $showDuplicateWarning = ($alreadyPurchased ?? false) || isset($pendingOrder);
    $package = $selectedPackage ?? null;
    $auto = $autoCouponData ?? null;
    $thumbUrl = $product->thumbnail
        ? asset('storage/' . $product->thumbnail)
        : ($product->landingPage?->hero_image ? asset('storage/' . $product->landingPage->hero_image) : null);
    $checkoutBasePrice = (float) ($package ? $package->price : $product->price);
    $compare = $package ? $package->compare_at_price : $product->compare_at_price;
    $checkoutCompareAt = $compare !== null && (float) $compare > $checkoutBasePrice ? (float) $compare : null;
    $pkgDurationLabel = $package ? match($package->duration_type) {
        '1_month' => '1 Bulan',
        '6_months' => '6 Bulan',
        '1_year' => '1 Tahun',
        'lifetime' => 'Lifetime',
        default => $package->duration_type,
    } : null;
@endphp

@section('content')
<div class="vt-wrap" x-data="{ showWarning: {{ $showDuplicateWarning ? 'true' : 'false' }} }">

    @if($showDuplicateWarning)
    <div x-show="showWarning" x-cloak x-transition.opacity class="vt-modal" role="dialog" aria-modal="true" aria-labelledby="dup-title">
        <div class="vt-tile vt-modal-box" @click.outside="showWarning = false">
            <span class="vt-ico vt-ico--amber"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M4.93 19h14.14a2 2 0 001.74-3L13.74 4a2 2 0 00-3.48 0L3.19 16a2 2 0 001.74 3z"></path></svg></span>
            <h3 id="dup-title">
                @if($alreadyPurchased ?? false)
                    Anda sudah pernah membeli produk ini
                @else
                    Pesanan masih menunggu pembayaran
                @endif
            </h3>
            @if($alreadyPurchased ?? false)
                <p>Produk <strong>{{ $product->title }}</strong> sudah ada di akun Anda. Apakah Anda yakin ingin membelinya lagi?</p>
            @endif
            @if(isset($pendingOrder))
                <p>Anda masih memiliki pesanan <strong>#{{ $pendingOrder->id }}</strong> untuk produk ini yang menunggu pembayaran/konfirmasi. Sebaiknya selesaikan atau batalkan pesanan tersebut terlebih dahulu.</p>
            @endif
            <div class="vt-modal-actions">
                @if(isset($pendingOrder))
                    <a href="{{ route('checkout.manual', $pendingOrder->id) }}" class="vt-btn vt-btn--ink">Lihat Pesanan Pending</a>
                @endif
                <button type="button" @click="showWarning = false" class="vt-btn {{ isset($pendingOrder) ? 'vt-btn--line' : 'vt-btn--ink' }}">Ya, saya mengerti, lanjutkan</button>
                <a href="{{ route('product.show', $product->slug) }}" class="vt-btn vt-btn--line">Batal</a>
            </div>
        </div>
    </div>
    @endif

    <div class="vt-land vt-land--narrow">
        <section class="vt-tile vt-pay c-7">
            <h1>Checkout</h1>

            <div class="vt-item">
                @if($thumbUrl)
                    <img src="{{ $thumbUrl }}" alt="{{ $product->title }}">
                @else
                    <span class="vt-ico"><x-icon name="box" /></span>
                @endif
                <div>
                    <h2>{{ $product->title }}</h2>
                    <p>{{ Str::limit(str_replace('**', '', (string) $product->description), 100) }}</p>
                    @if($package)
                        <span class="vt-pill">Paket: {{ $package->displayLabel() }} · {{ $pkgDurationLabel }}</span>
                    @endif
                </div>
            </div>

            @if(request()->cookie('ref'))
                <div class="vt-alert vt-alert-success">Kode referral terdeteksi: <strong>{{ request()->cookie('ref') }}</strong></div>
            @endif

            @if($auto)
                <div class="vt-alert vt-alert-success">
                    Kupon <strong>{{ $auto['code'] }}</strong>@if($auto['member_name']) dari {{ $auto['member_name'] }}@endif telah diterapkan — diskon {{ $auto['discount_label'] }} ({{ $auto['discount_formatted'] }})
                </div>
            @endif

            <div class="vt-coupon">
                <label for="coupon_input" class="vt-label">Punya kode kupon?</label>
                <div>
                    <input type="text" id="coupon_input" class="vt-input" placeholder="Masukkan kode kupon" autocomplete="off" value="{{ $auto ? $auto['code'] : '' }}" @if($auto) readonly @endif>
                    <button type="button" id="apply-coupon" class="vt-btn vt-btn--line" @if($auto) disabled @endif>Terapkan</button>
                </div>
                <div id="coupon-message" class="vt-msg hidden" role="status"></div>
            </div>
        </section>

        <aside class="vt-tile vt-dark vt-sum c-5">
            <h2>Ringkasan</h2>
            <dl>
                <div>
                    <dt>Harga asli</dt>
                    <dd>@if($checkoutCompareAt !== null)<s>{{ $rupiah($checkoutCompareAt) }}</s> @endif<span id="product-price">{{ $rupiah($checkoutBasePrice) }}</span></dd>
                </div>
                <div id="coupon-summary" class="{{ $auto ? '' : 'hidden' }}">
                    <dt>Diskon (<span id="coupon-name">{{ $auto ? $auto['name'] : '' }}</span>)</dt>
                    <dd id="discount-value">{{ $auto ? '-' . $auto['discount_formatted'] : '' }}</dd>
                </div>
                <div class="vt-sum-total">
                    <dt>Total bayar</dt>
                    <dd id="final-price">{{ $auto ? $auto['final_price_formatted'] : $rupiah($checkoutBasePrice) }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('checkout.process', $product->slug) }}" id="checkout-form">
                @csrf
                <input type="hidden" name="coupon_code" id="coupon_code_hidden" value="{{ $auto ? $auto['code'] : '' }}">
                @if($package)
                    <input type="hidden" name="package_id" value="{{ $package->id }}">
                @endif
                <button type="submit" class="vt-btn vt-btn--lime vt-btn--lg vt-btn--block">Bayar Sekarang</button>
            </form>

            @if(($activePaymentMethod ?? 'xendit') === 'manual')
                <p>Anda akan diarahkan ke halaman transfer bank manual</p>
            @elseif(($activePaymentMethod ?? 'xendit') === 'pakasir')
                <p>Anda akan diarahkan ke halaman pembayaran Pakasir</p>
            @else
                <p>Anda akan diarahkan ke halaman pembayaran Xendit</p>
            @endif
        </aside>
    </div>
</div>

<script>
document.getElementById('apply-coupon').addEventListener('click', function() {
    const code = document.getElementById('coupon_input').value.trim();
    if (!code) return;

    const btn = this;
    const basePrice = document.getElementById('product-price').textContent;
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    fetch('{{ route("checkout.apply-coupon", $product->slug) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ coupon_code: code, package_id: document.querySelector('#checkout-form [name=package_id]')?.value })
    })
    .then(response => response.json())
    .then(data => {
        const msgEl = document.getElementById('coupon-message');
        const summaryEl = document.getElementById('coupon-summary');

        if (data.success) {
            msgEl.className = 'vt-msg vt-msg--ok';
            msgEl.textContent = data.message;
            summaryEl.classList.remove('hidden');
            document.getElementById('coupon-name').textContent = data.coupon_name;
            document.getElementById('discount-value').textContent = '-' + data.discount_formatted;
            document.getElementById('final-price').textContent = data.final_price_formatted;
            document.getElementById('coupon_code_hidden').value = code.toUpperCase();
        } else {
            msgEl.className = 'vt-msg vt-msg--bad';
            msgEl.textContent = data.message;
            summaryEl.classList.add('hidden');
            document.getElementById('final-price').textContent = basePrice;
            document.getElementById('coupon_code_hidden').value = '';
        }
    })
    .catch(() => {
        const msgEl = document.getElementById('coupon-message');
        msgEl.className = 'vt-msg vt-msg--bad';
        msgEl.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Terapkan';
    });
});
</script>
@endsection
