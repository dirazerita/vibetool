@extends('layouts.dashboard')
@section('title', 'Detail Request: ' . $softwareRequest->title)

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('dashboard.software-requests.index') }}"><x-icon name="back"/>Kembali ke daftar</a>
        <h1>{{ $softwareRequest->title }}</h1>
        <p>Dikirim {{ $softwareRequest->created_at->timezone(config('app.timezone'))->format('d M Y H:i') }}</p>
    </div>
    <span class="dk-badge dk-badge--{{ $softwareRequest->statusTone() }}">{{ $softwareRequest->statusLabel() }}</span>
</div>

<div class="dk-split">
    <div class="dk-card dk-pad dk-detail">
        <div>
            <h2>Apa gunanya?</h2>
            <p>{{ $softwareRequest->purpose }}</p>
        </div>
        <div>
            <h2>Masalah yang ingin diselesaikan</h2>
            <p>{{ $softwareRequest->problem_to_solve }}</p>
        </div>
        <div>
            <h2>Fitur penting</h2>
            <p>{{ $softwareRequest->key_features }}</p>
        </div>
        @if($softwareRequest->additional_notes)
            <div>
                <h2>Catatan tambahan</h2>
                <p>{{ $softwareRequest->additional_notes }}</p>
            </div>
        @endif
    </div>

    <div class="dk-stack">
        @if($softwareRequest->admin_response)
            <div class="dk-card dk-pad dk-detail" style="background: var(--vt-lime); border-color: var(--vt-lime)">
                <div>
                    <h2 style="color: #2d3a10">Respon dari Admin{{ $softwareRequest->admin_responded_at ? ', '.$softwareRequest->admin_responded_at->timezone(config('app.timezone'))->format('d M Y H:i') : '' }}</h2>
                    <p>{{ $softwareRequest->admin_response }}</p>
                </div>
                @if($softwareRequest->product)
                    <a href="{{ route('product.show', $softwareRequest->product->slug) }}" target="_blank" class="dk-btn dk-btn-primary w-full">Lihat Produk: {{ $softwareRequest->product->title }}</a>
                @endif
            </div>
        @endif

        <div class="dk-card dk-pad dk-detail">
            <div>
                <h2>Siapa yang akan pakai?</h2>
                <p>{{ $softwareRequest->target_users }}</p>
            </div>
            <div>
                <h2>Platform</h2>
                <div class="dk-tags">
                    @foreach($softwareRequest->platformLabels() as $label)
                        <span class="dk-badge">{{ $label }}</span>
                    @endforeach
                </div>
            </div>
            @if($softwareRequest->similar_apps)
                <div>
                    <h2>Aplikasi sejenis</h2>
                    <p>{{ $softwareRequest->similar_apps }}</p>
                </div>
            @endif
            @if($softwareRequest->budget_range)
                <div>
                    <h2>Estimasi budget</h2>
                    <p>{{ $softwareRequest->budgetLabel() }}</p>
                </div>
            @endif
            @if($softwareRequest->urgency)
                <div>
                    <h2>Kapan butuh</h2>
                    <p>{{ $softwareRequest->urgencyLabel() }}</p>
                </div>
            @endif
            @if($softwareRequest->hasAttachment())
                <div>
                    <h2>Lampiran</h2>
                    <a href="{{ route('dashboard.software-requests.attachment', $softwareRequest) }}" class="dk-file" target="_blank"><x-icon name="file"/>{{ $softwareRequest->attachment_name }} ({{ $softwareRequest->attachmentSizeHuman() }})</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
