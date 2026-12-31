@extends('layouts.admin')
@section('title', 'Edit Kupon')

@section('content')
<div class="dk-head">
    <div>
        <a href="{{ route('admin.coupons.index') }}" class="dk-back"><x-icon name="back"/>Kelola Kupon</a>
        <h1>Edit Kupon: {{ $coupon->code }}</h1>
    </div>
    <a href="{{ route('admin.coupons.show', $coupon) }}" class="dk-btn dk-btn-outline">Lihat detail</a>
</div>
@include('admin.coupons._form')
@endsection
