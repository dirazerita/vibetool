@extends('layouts.dashboard')
@section('title', 'Video Tutorial - ' . $product->title)

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('dashboard.video-tutorials') }}"><x-icon name="back"/>Kembali ke Daftar</a>
        <h1>{{ $product->title }}</h1>
        <p>{{ $tutorials->count() }} video tutorial tersedia</p>
    </div>
</div>

@if($tutorials->isEmpty())
    <div class="dk-card dk-empty">Belum ada video tutorial untuk produk ini.</div>
@else
    <div class="dk-cards dk-cards--wide">
        @foreach($tutorials as $index => $tutorial)
            <article class="dk-card dk-pad dk-promo">
                @if($tutorial->embed_url)
                    <iframe src="{{ $tutorial->embed_url }}" title="{{ $tutorial->title }}" class="dk-video" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                @endif
                <div>
                    <h2 class="dk-tile-title">{{ $index + 1 }}. {{ $tutorial->title }}</h2>
                    @if($tutorial->description)<p class="dk-hint">{{ $tutorial->description }}</p>@endif
                </div>
                @unless($tutorial->embed_url)
                    <div class="dk-promo-actions"><a href="{{ $tutorial->video_url }}" target="_blank" rel="noopener" class="dk-btn dk-btn-primary"><x-icon name="video"/>Tonton Video</a></div>
                @endunless
            </article>
        @endforeach
    </div>
@endif
@endsection
