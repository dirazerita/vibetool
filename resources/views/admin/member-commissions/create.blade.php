@extends('layouts.admin')
@section('title', 'Tambah Komisi Khusus')

@section('content')
<div class="dk-head">
    <div>
        <a href="{{ route('admin.member-commissions.index') }}" class="dk-back"><x-icon name="back"/>Komisi Khusus Member</a>
        <h1>Tambah Komisi Khusus</h1>
    </div>
</div>
@include('admin.member-commissions._form')
@endsection
