@extends('layouts.admin')
@section('title', 'Pesan - ' . $member->name)

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('admin.messages.index') }}"><x-icon name="back"/>Kembali</a>
        <h1>{{ $member->name }}</h1>
        <p>{{ $member->email }}@if($member->whatsapp_number), WA: {{ $member->whatsapp_number }}@endif</p>
    </div>
    <a href="{{ route('admin.members.edit', $member) }}" class="dk-btn dk-btn-outline">Edit Member</a>
</div>

@include('shared.chat', [
    'fileRoute' => 'admin.messages.attachment',
    'action' => route('admin.messages.store', $member),
    'hint' => 'Balas ke '.$member->name.'...',
    'empty' => 'Belum ada pesan. Tulis pesan untuk memulai percakapan dengan member ini.',
])
@endsection
