@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
@include('shared.product-tabs', ['area' => 'admin', 'on' => 'produk'])
@include('admin.products._form')
@endsection
