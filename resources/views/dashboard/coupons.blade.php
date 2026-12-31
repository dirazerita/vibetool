@extends('layouts.dashboard')
@section('title', 'Kuponku')

@section('content')
<div class="dk-head">
    <div>
        <h1>Kuponku</h1>
        <p>Kode diskon yang bisa dipakai saat checkout atau dibagikan ke calon pembeli.</p>
    </div>
</div>

@if($assignedCoupons->isNotEmpty())
    <h2 class="dk-tile-title mb-3">Kupon Khusus Saya</h2>
    <div class="dk-cards dk-cards--wide mb-8">
        @foreach($assignedCoupons as $coupon)
            @include('dashboard.partials.coupon', ['plain' => false])
        @endforeach
    </div>
@endif

@if($globalCoupons->isNotEmpty())
    <h2 class="dk-tile-title">Kupon Umum</h2>
    <p class="dk-hint mb-3">Kupon ini tersedia untuk semua member.</p>
    <div class="dk-cards dk-cards--wide">
        @foreach($globalCoupons as $coupon)
            @include('dashboard.partials.coupon', ['plain' => true])
        @endforeach
    </div>
@endif

@if($assignedCoupons->isEmpty() && $globalCoupons->isEmpty())
    <div class="dk-card dk-empty">
        <p class="dk-sub">Belum ada kupon</p>
        <p class="dk-hint">Saat ini tidak ada kupon yang tersedia untuk akun Anda.</p>
    </div>
@endif
@endsection
