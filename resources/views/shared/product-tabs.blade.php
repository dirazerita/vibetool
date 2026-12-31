{{--
    Judul dan tab halaman edit produk, dipakai admin dan member.
    $product, $area (admin|dashboard), $on (produk|landing|ai|video).
--}}
@php
    $tabs = array_filter([
        'produk' => ['Produk', $area === 'admin' ? 'admin.products.edit' : 'dashboard.member-products.edit'],
        'landing' => ['Landing Page', "$area.products.landing-page"],
        'ai' => $area === 'admin' ? ['Landing Page AI', 'admin.products.landing-page-ai'] : null,
        'video' => ['Video Tutorial', "$area.products.video-tutorials"],
    ]);
@endphp
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route($area === 'admin' ? 'admin.products.index' : 'dashboard.member-products') }}"><x-icon name="back"/>{{ $area === 'admin' ? 'Produk' : 'Produk Saya' }}</a>
        <h1>Edit Produk: {{ $product->title }}</h1>
    </div>
    <a href="{{ route('product.show', $product->slug) }}" target="_blank" rel="noopener" class="dk-btn dk-btn-outline">Lihat Halaman<x-icon name="arrow"/></a>
</div>

<nav class="dk-tabs" aria-label="Bagian produk">
    @foreach($tabs as $key => [$label, $routeName])
        <a href="{{ route($routeName, $product) }}" class="dk-tab {{ $on === $key ? 'is-on' : '' }}" @if($on === $key) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
