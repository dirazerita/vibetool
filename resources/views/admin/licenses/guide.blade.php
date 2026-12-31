@extends('layouts.admin')
@section('title', 'Panduan Lisensi')

@section('content')
@include('shared.license-guide', ['admin' => true])
@endsection
