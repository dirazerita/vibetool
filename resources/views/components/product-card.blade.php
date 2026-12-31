{{--
    Kartu produk di dashboard: gambar persegi, nama, lalu isi bebas.
    Slot: badges (label di atas gambar), actions (tombol di dasar kartu).
--}}
@props(['product' => null])
@php
    $name = $product->title ?? 'Produk telah dihapus';
    $image = $product?->thumbnail ?: $product?->landingPage?->hero_image;
@endphp
<article {{ $attributes->class('dk-card dk-prod') }}>
    <div class="dk-prod-img">
        @if($image)
            <img src="{{ asset('storage/' . $image) }}" alt="{{ $name }}" loading="lazy" decoding="async">
        @else
            <span class="vt-grain" aria-hidden="true">{{ $name }}</span>
        @endif
        @isset($badges)<div class="dk-tags">{{ $badges }}</div>@endisset
    </div>
    <div class="dk-prod-body">
        <h2 class="dk-tile-title">{{ $name }}</h2>
        {{ $slot }}
        @isset($actions)<div class="dk-prod-actions">{{ $actions }}</div>@endisset
    </div>
</article>
