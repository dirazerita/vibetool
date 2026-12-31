@extends('layouts.dashboard')
@section('title', 'Landing Page - ' . $product->title)

@section('content')
@include('shared.landing-editor', ['area' => 'dashboard'])
@endsection
