@extends('layouts.public')
@section('title', $product->title . ' - VibeTool.Id')

@php
    $registerUrl = route('register');
    if (session('ref_code')) {
        $registerUrl .= '?ref=' . urlencode(session('ref_code'));
    }
    $isFree = $product->isFree();
    $ctaLabel = $isFree ? 'Dapatkan Gratis' : 'Beli Sekarang';
    $thumbUrl = $product->thumbnail ? asset('storage/' . $product->thumbnail) : null;
@endphp

@section('content')
<div class="vt-wrap">
    <div class="vt-land">
        <section class="vt-hero vt-hero--side {{ $thumbUrl ? 'c-7' : 'c-12' }}">
            <a href="{{ route('home') }}#produk" class="vt-pill vt-pill--link"><x-icon name="back" /> Semua produk</a>
            <h1 class="vt-hero-title vt-hero-title--fade">{{ $product->title }}</h1>
            <p class="vt-hero-sub">{!! nl2br(e(str_replace('**', '', (string) $product->description))) !!}</p>
        </section>

        @if($thumbUrl)
            <div class="vt-tile vt-shot c-5">
                <span class="vt-thumb">
                    <img src="{{ $thumbUrl }}" alt="" class="vt-thumb-fill" aria-hidden="true">
                    <img src="{{ $thumbUrl }}" alt="{{ $product->title }}" fetchpriority="high" decoding="async">
                </span>
            </div>
        @endif

        <div class="vt-tile vt-lime vt-buy c-12">
            <div>
                <span class="vt-buy-label">Harga</span>
                @if($isFree)
                    <strong class="vt-buy-price">Gratis</strong>
                    <p>Klaim langsung — login pakai akun VibeTool.Id kamu</p>
                @else
                    <strong class="vt-buy-price">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                @endif
            </div>
            @auth
                @if($isFree)
                    <form method="POST" action="{{ route('free.claim', $product->slug) }}">
                        @csrf
                        <button type="submit" class="vt-btn vt-btn--ink vt-btn--lg">{{ $ctaLabel }}</button>
                    </form>
                @else
                    <a href="{{ route('checkout', $product->slug) }}" class="vt-btn vt-btn--ink vt-btn--lg">{{ $ctaLabel }}</a>
                @endif
            @else
                <a href="{{ $registerUrl }}" class="vt-btn vt-btn--ink vt-btn--lg">{{ $ctaLabel }}</a>
            @endauth
        </div>
    </div>
</div>
@endsection
