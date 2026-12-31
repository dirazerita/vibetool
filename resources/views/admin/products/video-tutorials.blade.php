@extends('layouts.admin')
@section('title', 'Video Tutorial - ' . $product->title)

@section('content')
@include('shared.video-tutorial-editor', ['area' => 'admin'])
@endsection
