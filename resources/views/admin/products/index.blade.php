@extends('layouts.admin')
@section('title', 'Kelola Produk')

@section('content')
@php
    $pendingCount = \App\Models\Product::where('approval_status', 'pending')->whereNotNull('created_by')->count();
    $types = ['software' => 'Software / Lisensi', 'free' => 'Produk Gratis'];
    $approvals = ['pending' => ['Menunggu persetujuan', 'amber'], 'rejected' => ['Ditolak', 'red']];
@endphp
<div class="dk-head">
    <div>
        <h1>Kelola Produk</h1>
        <p>{{ $products->total() }} produk di katalog.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @if($pendingCount > 0)
            <a href="{{ route('admin.products.pending') }}" class="dk-btn dk-btn-warning"><x-icon name="clock"/>Menunggu Persetujuan ({{ $pendingCount }})</a>
        @endif
        <a href="{{ route('admin.products.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Tambah Produk</a>
    </div>
</div>

@if($products->isEmpty())
    <div class="dk-card dk-empty">Belum ada produk.</div>
@else
    <div class="dk-cards">
        @foreach($products as $product)
            @php
                $lp = $product->landingPage;
                $approval = $product->isMemberSubmitted() ? ($approvals[$product->approval_status] ?? null) : null;
            @endphp
            <x-product-card :product="$product">
                <x-slot:badges>
                    <span class="dk-badge {{ $product->is_active ? 'dk-badge--green' : 'dk-badge--red' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    @if($lp)<span class="dk-badge">Landing page {{ $lp->is_published ? 'published' : 'draft' }}</span>@endif
                    @if($approval)<span class="dk-badge dk-badge--{{ $approval[1] }}">{{ $approval[0] }}</span>@endif
                </x-slot>
                <div>
                    <p class="dk-price"><strong>{{ $product->isFree() ? 'GRATIS' : 'Rp ' . number_format($product->price, 0, ',', '.') }}</strong></p>
                    <p class="dk-meta">{{ $types[$product->product_type] ?? 'Produk Digital' }}{{ $product->isMemberSubmitted() ? ', diupload member' : '' }}</p>
                    @unless($product->isFree())
                        <p class="dk-meta">Komisi {{ (float) $product->commission_percent }}% sudah beli, {{ (float) ($product->commission_percent_non_owner ?? $product->commission_percent) }}% belum beli</p>
                    @endunless
                </div>
                <x-slot:actions>
                    <a href="{{ route('admin.products.edit', $product) }}" class="dk-btn dk-btn-primary"><x-icon name="edit"/>Edit</a>
                    <div class="grid grid-cols-3 gap-2">
                        <a href="{{ route('admin.products.landing-page', $product) }}" class="dk-btn dk-btn-outline px-2">Landing</a>
                        <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="dk-btn dk-btn-outline px-2">Preview</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-btn dk-btn-danger w-full px-2">Hapus</button>
                        </form>
                    </div>
                </x-slot>
            </x-product-card>
        @endforeach
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endif
@endsection
