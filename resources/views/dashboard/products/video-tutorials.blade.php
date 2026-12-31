@extends('layouts.dashboard')
@section('title', 'Video Tutorial - ' . $product->title)

@section('content')
@include('shared.video-tutorial-editor', ['area' => 'dashboard'])
@endsection
