@extends('layouts.public')
@section('title', 'VibeTool.Id - Marketplace Produk Digital')

@php
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $thumb = fn ($p) => $p->thumbnail
        ? asset('storage/' . $p->thumbnail)
        : ($p->landingPage?->hero_image ? asset('storage/' . $p->landingPage->hero_image) : null);
    $priceText = fn ($p) => $p->isFree() ? 'Gratis' : ($p->hasPackages() ? 'Mulai ' : '') . $rupiah($p->startingPrice());

    // Rak di hero: produk terbaru berdiri di batang yang menyala, sisanya mengisi batang lain.
    $shelf = $products->take(6)->values();
    $rises = [14, 54, 0, 78, 34, 62];
    if ($shelf->count() > 2) {
        $lit = min(3, $shelf->count() - 1);
        $newest = $shelf->shift();
        $shelf->splice($lit, 0, [$newest]);
    } else {
        $lit = 0;
    }

    // Susunan bento 4 kolom: produk terbaru 2 kolom, lainnya 1 kolom, tile kecil 1 kolom,
    // dan tile ajakan mengisi sisa baris supaya tidak pernah ada lubang.
    $units = ($products->isEmpty() ? 0 : $products->count() + 1) + 1;
    $fillLg = 4 - ($units % 4);
    $fillSm = $products->count() > 1 && ($products->count() - 1) % 2 === 1 ? 1 : 2;
    $stackAfter = min(2, max(0, $products->count() - 1));
    $freeProducts = $products->filter(fn ($p) => $p->isFree());
@endphp

@section('content')
<div class="vt-wrap">
    <section class="vt-hero">
        <span class="vt-pill">Tools &amp; Produk Digital Terbaik untuk Bisnismu</span>
        <h1 class="vt-hero-title vt-hero-title--fade">Marketplace Produk Digital</h1>
        <p class="vt-hero-sub">Temukan produk digital berkualitas dan dapatkan komisi sebagai affiliator!</p>
        <div class="vt-hero-actions">
            @guest
                <a href="{{ route('register') }}" class="vt-btn vt-btn--white vt-btn--lg">Daftar Sekarang</a>
                <a href="#produk" class="vt-btn vt-btn--text vt-btn--lg">Lihat Produk <x-icon name="down" /></a>
            @else
                <a href="#produk" class="vt-btn vt-btn--white vt-btn--lg">Jelajahi Produk <x-icon name="down" /></a>
            @endguest
        </div>

        @if($shelf->isNotEmpty())
        <div class="vt-panel">
            <div class="vt-panel-head"><span>Rak produk</span><span>{{ $products->count() }} produk</span></div>
            <div class="vt-shelf">
                @foreach($shelf as $i => $product)
                    <a href="{{ route('product.show', $product->slug) }}" class="vt-bar {{ $i === $lit ? 'vt-bar--lit' : '' }}" style="--rise: {{ $rises[$i] }}; --i: {{ $i }}">
                        @if($i === $lit)<span class="vt-bar-tag">Terbaru</span>@endif
                        @if($thumb($product))
                            <img src="{{ $thumb($product) }}" alt="" class="vt-bar-img" decoding="async">
                        @else
                            <span class="vt-bar-img vt-bar-empty">{{ $product->title }}</span>
                        @endif
                        <span class="vt-bar-name">{{ $product->title }}</span>
                        <span class="vt-bar-price">{{ $priceText($product) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </section>
</div>

<div class="vt-wrap" id="produk" style="scroll-margin-top: 84px;">
    <div class="vt-sec">
        <h2>Tools Produk Marketing Terbaik</h2>
        <p>Pilih tool yang tepat, kembangkan bisnismu lebih cepat.</p>
    </div>

    <div class="vt-bento">
        @foreach($products as $product)
            @php
                $url = $thumb($product);
                $wide = $loop->first;
                $hasPkg = $product->hasPackages();
                $compareAt = ! $hasPkg && $product->compare_at_price !== null && (float) $product->compare_at_price > (float) $product->price
                    ? (float) $product->compare_at_price
                    : null;
            @endphp
            <a href="{{ route('product.show', $product->slug) }}" class="vt-tile vt-prod {{ $wide ? 'vt-prod--wide' : '' }}">
                <span class="vt-thumb">
                    @if($url)
                        <img src="{{ $url }}" alt="" class="vt-thumb-fill" aria-hidden="true" loading="lazy" decoding="async">
                        <img src="{{ $url }}" alt="{{ $product->title }}" loading="lazy" decoding="async">
                    @else
                        <span class="vt-thumb-text vt-aurora">{{ $product->title }}</span>
                    @endif
                </span>
                <span class="vt-prod-body">
                    <h3 class="vt-prod-title">{{ $product->title }}</h3>
                    <span class="vt-prod-desc">{{ str_replace('**', '', (string) $product->description) }}</span>
                    <span class="vt-prod-foot">
                        @if($product->isFree())
                            <span class="vt-price vt-price--free">Gratis</span>
                        @else
                            <span class="vt-price">
                                @if($compareAt !== null)<s>{{ $rupiah($compareAt) }}</s>@endif
                                @if($hasPkg)<small>Mulai</small>@endif
                                {{ $rupiah($product->startingPrice()) }}
                            </span>
                        @endif
                        <span class="vt-go {{ $wide ? 'vt-go--text' : '' }}">@if($wide)<span>Detail</span>@endif<x-icon name="arrow" /></span>
                    </span>
                </span>
            </a>

            @if($loop->index === $stackAfter)
                @include('partials.home-notes')
            @endif
        @endforeach

        @if($products->isEmpty())
            @include('partials.home-notes')
        @endif

        <div class="vt-tile vt-grain vt-cta {{ $fillLg === 4 ? 'vt-cta--row' : '' }}" style="--fill-lg: {{ $fillLg }}; --fill-sm: {{ $fillSm }}">
            <div>
                <h2>Dapatkan komisi sebagai affiliator</h2>
                <p>Bagikan link produk milikmu. Setiap penjualan dari link itu menambah saldo akunmu.</p>
            </div>
            @guest
                <a href="{{ route('register') }}" class="vt-btn vt-btn--ink">Daftar Sekarang</a>
            @else
                <a href="{{ route('dashboard.products') }}" class="vt-btn vt-btn--ink">Ambil Link Produk</a>
            @endguest
        </div>
    </div>
</div>
@endsection
