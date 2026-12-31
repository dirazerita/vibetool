@extends('layouts.dashboard')
@section('title', 'Panduan Lisensi')

@section('content')
@include('shared.license-guide', ['admin' => false])
@endsection
