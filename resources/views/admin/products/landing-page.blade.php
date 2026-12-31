@extends('layouts.admin')
@section('title', 'Landing Page - ' . $product->title)

@section('content')
@include('shared.landing-editor', ['area' => 'admin'])
@endsection
