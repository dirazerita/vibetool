@extends('layouts.dashboard')
@section('title', 'Upload Produk Baru')

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('dashboard.member-products') }}"><x-icon name="back"/>Produk Saya</a>
        <h1>Upload Produk Baru</h1>
        <p>Produk ditinjau admin dulu sebelum dipublikasikan. Pengaturan komisi ditentukan oleh admin.</p>
    </div>
</div>

@include('dashboard.partials.member-product-form', ['product' => null])
@endsection
