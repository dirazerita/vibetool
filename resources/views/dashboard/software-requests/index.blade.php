@extends('layouts.dashboard')
@section('title', 'Request Software')

@section('content')
<div class="dk-head">
    <div>
        <h1>Request Software</h1>
        <p>Punya ide aplikasi atau software yang kamu butuhkan? Cerita di sini, tim kami akan review dan kabari kamu.</p>
    </div>
    <a href="{{ route('dashboard.software-requests.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Kirim Request Baru</a>
</div>

@if($requests->isEmpty())
    <div class="dk-card dk-empty">
        <p class="dk-sub">Belum ada request.</p>
        <p class="dk-hint">Klik "Kirim Request Baru" di atas untuk mulai cerita ide aplikasi kamu.</p>
    </div>
@else
    <div class="dk-cards">
        @foreach($requests as $req)
            <a href="{{ route('dashboard.software-requests.show', $req) }}" class="dk-card dk-pad dk-tile-link">
                <div class="dk-tags">
                    <span class="dk-badge dk-badge--{{ $req->statusTone() }}">{{ $req->statusLabel() }}</span>
                    @if($req->hasUnseenResponse())
                        <span class="dk-badge dk-badge--violet">Ada respon baru</span>
                    @endif
                </div>
                <h2 class="dk-tile-title mt-4">{{ $req->title }}</h2>
                <p class="dk-hint">{{ \Illuminate\Support\Str::limit($req->purpose, 140) }}</p>
                <p class="dk-meta mt-auto pt-4">
                    {{ $req->created_at->timezone(config('app.timezone'))->format('d M Y') }}@if(! empty($req->platforms)), {{ \Illuminate\Support\Str::limit(implode(', ', $req->platformLabels()), 40) }}@endif
                </p>
            </a>
        @endforeach
    </div>

    <div class="mt-6">{{ $requests->links() }}</div>
@endif
@endsection
