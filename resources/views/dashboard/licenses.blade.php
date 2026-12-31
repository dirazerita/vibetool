@extends('layouts.dashboard')
@section('title', 'Lisensi Saya')

@section('content')
<div class="dk-head">
    <div>
        <h1>Lisensi Saya</h1>
        <p>Kunci lisensi untuk software dan tool yang sudah kamu beli.</p>
    </div>
</div>

@if($pendingOrders->isNotEmpty())
    <div class="dk-alert dk-alert-warning">
        <p class="font-bold">Lisensi belum tersedia</p>
        <p>Pembayaran kamu sudah dikonfirmasi. Lisensi sedang diproses dan akan segera tersedia untuk:</p>
        <ul class="list-disc pl-5 mt-1">
            @foreach($pendingOrders as $order)
                <li>{{ $order->product->title ?? '-' }}, order #{{ $order->id }}, {{ $order->created_at->format('d M Y H:i') }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($licenses->isEmpty() && $pendingOrders->isEmpty())
    <div class="dk-card dk-empty">
        <p class="dk-sub">Kamu belum memiliki lisensi.</p>
        <p class="dk-hint">Lisensi otomatis diberikan saat kamu membeli produk bertipe software atau tool.</p>
    </div>
@elseif($licenses->isNotEmpty())
    <div class="dk-cards dk-cards--wide">
        @foreach($licenses as $license)
            @php
                $product = $license->product;
                $name = $product->title ?? 'Produk telah dihapus';
                $image = $product?->thumbnail ?: $product?->landingPage?->hero_image;
                $devices = $license->devices;
                $maxDevices = max(1, (int) ($product->max_devices ?? 1));
                $isExternal = (bool) ($product->file_url ?? null);
            @endphp
            <article class="dk-card dk-pad dk-license">
                <div class="dk-mini">
                    @if($image)
                        <img src="{{ asset('storage/' . $image) }}" alt="">
                    @else
                        <span class="vt-grain" aria-hidden="true"></span>
                    @endif
                    <div>
                        <h2 class="dk-tile-title">{{ $name }}</h2>
                        <p class="dk-meta">{{ $license->order_id ? 'Order #' . $license->order_id . ', ' : '' }}{{ $license->assigned_at?->format('d M Y') ?? $license->created_at->format('d M Y') }}</p>
                        <div class="dk-tags mt-2">
                            @if($license->isLifetime())
                                <span class="dk-badge dk-badge--green">Lifetime</span>
                            @elseif($license->isExpired())
                                <span class="dk-badge dk-badge--red">Kedaluwarsa{{ $license->expires_at ? ' ' . $license->expires_at->format('d M Y') : '' }}</span>
                            @else
                                <span class="dk-badge dk-badge--green">Aktif{{ $license->expires_at ? ' s/d ' . $license->expires_at->format('d M Y') : '' }}</span>
                            @endif
                            <span class="dk-badge">Software / Tool</span>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="dk-label">Kunci Lisensi</p>
                    <div class="dk-copy">
                        <code class="dk-key">{{ $license->key }}</code>
                        <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $license->key }}"><x-icon name="copy"/><span>Salin</span></button>
                    </div>
                </div>

                @if($license->extra_info)
                    <div>
                        <p class="dk-label">Instruksi Aktivasi</p>
                        <p class="dk-hint whitespace-pre-line mt-0" style="overflow-wrap: anywhere">{{ $license->extra_info }}</p>
                    </div>
                @endif

                <div>
                    <div class="dk-row-between mb-2">
                        <p class="dk-label mb-0">Perangkat Terkoneksi</p>
                        <span class="dk-badge {{ $devices->count() >= $maxDevices ? 'dk-badge--amber' : '' }}">{{ $devices->count() }} / {{ $maxDevices }}</span>
                    </div>
                    @if($devices->isEmpty())
                        <p class="dk-hint mt-0">Belum ada perangkat yang terhubung. Lisensi siap diaktifkan di perangkat mana pun.</p>
                    @else
                        <dl class="dk-rows">
                            @foreach($devices as $device)
                                <div>
                                    <dt>{{ $device->label ?: 'Perangkat tanpa nama' }}@if($device->ip_address)<small>IP {{ $device->ip_address }}</small>@endif</dt>
                                    <dd class="dk-meta">{{ $device->last_seen_at?->diffForHumans() ?? '-' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        <form method="POST" action="{{ route('dashboard.licenses.reset-devices', $license->id) }}" class="mt-3"
                              onsubmit="return confirm('Reset perangkat lisensi ini? Semua perangkat yang terkoneksi akan dilepas dan kamu perlu mengaktifkan ulang di perangkat yang ingin dipakai.');">
                            @csrf
                            <button type="submit" class="dk-btn dk-btn-danger dk-btn-sm">Reset Perangkat</button>
                        </form>
                        <p class="dk-hint">Pakai ini kalau ingin pindah ke PC atau laptop lain, lalu aktifkan lisensi di perangkat baru.</p>
                    @endif
                </div>

                <div class="dk-promo-actions">
                    @if($product && ($product->file_url || $product->file_path) && $license->order && $license->order->download_token)
                        <a href="{{ route('download', $license->order->download_token) }}" @if($isExternal) target="_blank" rel="noopener" @endif class="dk-btn dk-btn-outline"><x-icon :name="$isExternal ? 'arrow' : 'download'"/>{{ $isExternal ? 'Buka Link Produk' : 'Download' }}</a>
                    @endif
                    @if($product)
                        <a href="{{ route('product.show', $product->slug) }}" target="_blank" rel="noopener" class="dk-btn dk-btn-soft">Detail Produk</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
