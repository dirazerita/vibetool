@extends('layouts.dashboard')
@section('title', 'Pembelian Saya')

@section('content')
<div class="dk-head">
    <div>
        <h1>Pembelian Saya</h1>
        <p>Unduh produk, lihat lisensi, dan lanjutkan pembayaran yang belum selesai.</p>
    </div>
</div>

@if($purchases->total() === 0)
    <div class="dk-card dk-empty">
        <p class="dk-sub mb-4">Kamu belum pernah membeli produk apa pun.</p>
        <a href="{{ route('home') }}" class="dk-btn dk-btn-primary">Lihat Produk</a>
    </div>
@else
    <div class="dk-cards">
        @foreach($purchases as $order)
            @php
                $product = $order->product;
                $hasFile = $product && ($product->file_path || $product->file_url);
                $isExternal = (bool) ($product->file_url ?? null);
                $isPendingManual = $order->status === 'pending' && $order->payment_method === 'manual';
                $isFreeProduct = $product && $product->isFree();
            @endphp
            <x-product-card :product="$product">
                @if($isPendingManual)
                    <x-slot:badges><span class="dk-badge dk-badge--amber">{{ $order->payment_proof ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran' }}</span></x-slot>
                @endif

                <div>
                    <p class="dk-price"><strong>{{ $isFreeProduct ? 'GRATIS' : 'Rp ' . number_format($order->amount, 0, ',', '.') }}</strong></p>
                    <p class="dk-meta">{{ $isPendingManual ? 'Dipesan' : ($isFreeProduct ? 'Diklaim' : 'Dibeli') }} {{ $order->created_at->format('d M Y H:i') }}</p>
                </div>

                @if($isFreeProduct && $order->status === 'paid')
                    <div class="dk-inset p-4">
                        <p class="dk-label mb-1">Cara Akses Software</p>
                        <p class="dk-hint" style="overflow-wrap: anywhere">Login ke software ini pakai email <strong>{{ auth()->user()->email }}</strong> dan password akun VibeTool.Id kamu.</p>
                    </div>
                @endif

                <x-slot:actions>
                    @if($isPendingManual)
                        <a href="{{ route('checkout.manual', $order->id) }}" class="dk-btn dk-btn-primary"><x-icon name="card"/>{{ $order->payment_proof ? 'Lihat Status Pembayaran' : 'Lanjutkan Pembayaran' }}</a>
                        <form method="POST" action="{{ route('checkout.manual.cancel', $order->id) }}" onsubmit="return confirm('Batalkan pesanan #{{ $order->id }}? Tindakan ini tidak bisa dibatalkan.');">
                            @csrf
                            <button type="submit" class="dk-btn dk-btn-danger w-full">Batalkan Pesanan</button>
                        </form>
                    @elseif($hasFile && $order->download_token)
                        <a href="{{ route('download', $order->download_token) }}" @if($isExternal) target="_blank" rel="noopener" @endif class="dk-btn dk-btn-primary"><x-icon :name="$isExternal ? 'arrow' : 'download'"/>{{ $isExternal ? 'Buka Link Produk' : 'Download Produk' }}</a>
                    @elseif(!$isFreeProduct)
                        <button type="button" disabled class="dk-btn dk-btn-outline">File belum tersedia</button>
                    @endif

                    @if($product && ($product->product_type ?? null) === 'software' && $order->status === 'paid')
                        <a href="{{ route('dashboard.licenses') }}" class="dk-btn dk-btn-outline"><x-icon name="key"/>Lihat Lisensi</a>
                    @endif
                    @if($product)
                        <a href="{{ route('product.show', $product->slug) }}" class="dk-btn dk-btn-soft">Lihat Detail Produk</a>
                    @endif
                </x-slot>
            </x-product-card>
        @endforeach
    </div>

    <div class="mt-6">{{ $purchases->links() }}</div>
@endif
@endsection
