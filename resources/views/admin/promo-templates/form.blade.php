@extends('layouts.admin')
@section('title', $template->exists ? 'Edit Template Promo' : 'Buat Template Promo')

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('admin.promo-templates.index') }}"><x-icon name="back"/>Kembali ke daftar</a>
        <h1>{{ $template->exists ? 'Edit Template Promo' : 'Buat Template Promo' }}</h1>
    </div>
</div>

@include('shared.promo-template-form', ['admin' => true])
@endsection
