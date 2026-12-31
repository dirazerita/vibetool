@extends('layouts.dashboard')
@section('title', $template->exists ? 'Edit Template Promo' : 'Buat Template Promo')

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('dashboard.promo-templates.index') }}"><x-icon name="back"/>Kembali ke daftar</a>
        <h1>{{ $template->exists ? 'Edit Template Promo' : 'Buat Template Promo' }}</h1>
        @unless($template->exists)
            <p>Buat template promo untuk produk yang Anda upload. Setelah dikirim, admin akan review dulu sebelum tampil di halaman promo.</p>
        @endunless
    </div>
</div>

@if($template->exists)
    @if($template->approval_status === 'pending')
        <p class="dk-alert dk-alert-warning">Status: Menunggu review admin. Setelah disetujui, template akan tampil di halaman promo semua member.</p>
    @elseif($template->approval_status === 'rejected')
        <p class="dk-alert dk-alert-error">Status: Ditolak admin. @if($template->rejection_reason) Alasan: {{ $template->rejection_reason }} @endif Edit dan simpan ulang untuk kirim ulang ke review.</p>
    @else
        <p class="dk-alert dk-alert-success">Status: Disetujui. Edit dan simpan ulang akan mengembalikan ke status menunggu review.</p>
    @endif
@endif

@include('shared.promo-template-form', ['admin' => false])
@endsection
