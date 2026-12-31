{{--
    Daftar produk Page Builder, dipakai bersama admin dan member.
    Wajib menerima: $products, $search, $indexUrl, $editRouteName.
--}}
<div class="dk-head">
    <div>
        <h1>Page Builder</h1>
        <p>Pilih produk, lalu susun landing page-nya dengan drag &amp; drop. Hasilnya otomatis mobile-friendly.</p>
    </div>
    <form method="GET" action="{{ $indexUrl }}" class="dk-search" role="search">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari produk..." aria-label="Cari produk" class="dk-input">
        <button type="submit" class="dk-btn dk-btn-primary">Cari</button>
    </form>
</div>

@if($products->isEmpty())
    <div class="dk-card dk-empty">Tidak ada produk{{ $search !== '' ? ' untuk pencarian "'.$search.'"' : '' }}.</div>
@else
    <div class="dk-cards">
        @foreach($products as $product)
            @php
                $lp = $product->landingPage;
                $hasBuilder = (bool) $lp?->builder_json;
            @endphp
            <x-product-card :product="$product">
                <x-slot:badges>
                    <span class="dk-badge {{ $hasBuilder ? 'dk-badge--violet' : '' }}">{{ $hasBuilder ? 'Dibuat via Builder' : ($lp ? 'LP Lama' : 'Belum ada LP') }}</span>
                    @if($lp?->is_published)<span class="dk-badge dk-badge--green">Published</span>@endif
                </x-slot>
                <p class="dk-meta" style="overflow-wrap: anywhere">/p/{{ $product->slug }}</p>
                <x-slot:actions>
                    <a href="{{ route($editRouteName, $product) }}" class="dk-btn dk-btn-primary"><x-icon name="edit"/>{{ $hasBuilder ? 'Edit Halaman' : 'Buat Halaman' }}</a>
                    <a href="{{ route('product.show', $product->slug) }}" target="_blank" rel="noopener" class="dk-btn dk-btn-outline">Lihat halaman publik</a>
                </x-slot>
            </x-product-card>
        @endforeach
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endif
