@extends('layouts.dashboard')
@section('title', 'Video Tutorial')

@section('content')
<div class="dk-head">
    <div>
        <h1>Video Tutorial</h1>
        <p>Pelajari cara menggunakan produk lewat video berikut.</p>
    </div>
</div>

@if($products->isEmpty())
    <div class="dk-card dk-empty">Belum ada video tutorial yang tersedia saat ini.</div>
@else
    <div class="dk-cards">
        @foreach($products as $product)
            <x-product-card :product="$product">
                <p class="dk-meta">{{ $product->videoTutorials->count() }} video tutorial</p>
                <x-slot:actions><a href="{{ route('dashboard.video-tutorials.show', $product) }}" class="dk-btn dk-btn-primary"><x-icon name="video"/>Tonton tutorial</a></x-slot>
            </x-product-card>
        @endforeach
    </div>
@endif
@endsection
