@extends('layouts.dashboard')
@section('title', 'Edit Produk')

@section('content')
@if($product->approval_status === 'approved')
    @include('shared.product-tabs', ['area' => 'dashboard', 'on' => 'produk'])
@else
    <div class="dk-head">
        <div>
            <a class="dk-back" href="{{ route('dashboard.member-products') }}"><x-icon name="back"/>Produk Saya</a>
            <h1>Edit Produk: {{ $product->title }}</h1>
        </div>
    </div>
@endif

@if($product->isRejected() && $product->rejection_reason)
    <div class="dk-alert dk-alert-error">
        <p><strong>Produk ditolak oleh admin:</strong> {{ $product->rejection_reason }}</p>
        <p>Perbaiki produk lalu submit ulang. Produk otomatis masuk antrian review kembali.</p>
    </div>
@endif

@include('dashboard.partials.member-product-form')
@endsection
