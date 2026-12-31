@extends('layouts.dashboard')
@section('title', 'Produk Saya')

@section('content')
@php
    $states = ['pending' => ['Menunggu Persetujuan', 'amber'], 'approved' => ['Disetujui', 'green'], 'rejected' => ['Ditolak', 'red']];
    $types = ['software' => 'Software / Lisensi', 'free' => 'Produk Gratis'];
@endphp
<div class="dk-head">
    <div>
        <h1>Produk Saya</h1>
        <p>Produk yang Anda jual di VibeTool. Setiap produk ditinjau admin sebelum tampil.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('dashboard.license-guide') }}" class="dk-btn dk-btn-outline"><x-icon name="book"/>Panduan lisensi</a>
        <a href="{{ route('dashboard.member-products.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Upload Produk Baru</a>
    </div>
</div>

@if($products->isEmpty())
    <div class="dk-card dk-empty">
        <p class="dk-sub">Belum ada produk yang diupload</p>
        <p class="dk-hint mb-4">Mulai upload produk pertama Anda. Produk akan ditinjau admin sebelum dipublikasikan.</p>
        <a href="{{ route('dashboard.member-products.create') }}" class="dk-btn dk-btn-primary">Upload Produk Baru</a>
    </div>
@else
    <div class="dk-cards">
        @foreach($products as $product)
            @php [$state, $tone] = $states[$product->approval_status] ?? ['Belum diketahui', 'amber']; @endphp
            <x-product-card :product="$product">
                <x-slot:badges><span class="dk-badge dk-badge--{{ $tone }}">{{ $state }}</span></x-slot>

                <div>
                    <p class="dk-price"><strong>{{ $product->isFree() ? 'GRATIS' : 'Rp ' . number_format($product->price, 0, ',', '.') }}</strong></p>
                    <p class="dk-meta">{{ $types[$product->product_type] ?? 'Produk Digital' }}</p>
                </div>

                @if($product->isRejected() && $product->rejection_reason)
                    <p class="dk-alert dk-alert-error mb-0"><strong>Alasan ditolak:</strong> {{ $product->rejection_reason }}</p>
                @endif

                <x-slot:actions>
                    <a href="{{ route('dashboard.member-products.edit', $product) }}" class="dk-btn dk-btn-primary"><x-icon name="edit"/>Edit</a>
                    @if($product->approval_status === 'approved')
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('dashboard.products.landing-page', $product) }}" class="dk-btn dk-btn-outline px-2">Landing Page</a>
                            <a href="{{ route('dashboard.products.video-tutorials', $product) }}" class="dk-btn dk-btn-outline px-2">Video Tutorial</a>
                        </div>
                    @endif
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="dk-btn dk-btn-soft px-2">Preview</a>
                        <form method="POST" action="{{ route('dashboard.member-products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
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
