@extends('layouts.dashboard')
@section('title', 'Pesan')

@section('content')
<div class="dk-head">
    <div>
        <h1>Pesan</h1>
        <p>Kirim pesan ke tim admin. Bisa melampirkan gambar, PDF, atau dokumen (maks 5MB).</p>
    </div>
</div>

@include('shared.chat', [
    'member' => null,
    'fileRoute' => 'dashboard.messages.attachment',
    'action' => route('dashboard.messages.store'),
    'hint' => 'Tulis pesan untuk admin...',
    'empty' => 'Belum ada pesan. Tulis pesan pertama Anda untuk tim admin.',
])
@endsection
