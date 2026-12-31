@extends('layouts.admin')
@section('title', 'Tambah Kupon')

@section('content')
<div class="dk-head">
    <div>
        <a href="{{ route('admin.coupons.index') }}" class="dk-back"><x-icon name="back"/>Kelola Kupon</a>
        <h1>Tambah Kupon</h1>
    </div>
</div>
@include('admin.coupons._form')
@endsection
