@extends('layouts.admin')
@section('title', 'Webhook #' . $delivery->id)

@section('content')
<div class="dk-head">
    <div>
        <a href="{{ route('admin.products.webhook-deliveries', $product) }}" class="dk-back"><x-icon name="back"/>Riwayat Webhook</a>
        <h1>Webhook #{{ $delivery->id }}</h1>
        <p>{{ $delivery->event }} untuk {{ $product->title }}</p>
    </div>
    @if($delivery->result === 'failed')
        <form method="POST" action="{{ route('admin.products.webhook-deliveries.retry', [$product, $delivery]) }}">
            @csrf
            <button type="submit" class="dk-btn dk-btn-primary">Kirim ulang</button>
        </form>
    @endif
</div>

<div class="dk-split dk-split--flip">
    <section class="dk-card dk-pad">
        <dl class="dk-rows">
            <div><dt>Status</dt><dd>@include('admin.webhook-deliveries._result')</dd></div>
            <div><dt>Percobaan</dt><dd>Ke-{{ $delivery->attempt }}</dd></div>
            <div><dt>Dibuat</dt><dd>{{ $delivery->created_at?->format('d M Y H:i:s') }}</dd></div>
            <div><dt>Dikirim</dt><dd>{{ $delivery->delivered_at?->format('d M Y H:i:s') ?? '-' }}</dd></div>
        </dl>
        <div class="dk-detail mt-5">
            <div><h2>URL</h2><p>{{ $delivery->url }}</p></div>
            <div><h2>Lisensi</h2><p>{{ $delivery->license?->key ?? '-' }}</p></div>
            @if($delivery->error_message)<div><h2>Galat</h2><p class="dk-neg">{{ $delivery->error_message }}</p></div>@endif
            @if($delivery->signature)<div><h2>Signature</h2><p>{{ $delivery->signature }}</p></div>@endif
        </div>
    </section>

    <div class="dk-stack">
        <section class="dk-card dk-pad">
            <h2 class="dk-tile-title mb-4">Data yang dikirim</h2>
            <pre class="dk-pre">{{ json_encode($delivery->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
        </section>
        @if($delivery->response_body)
            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">Jawaban server</h2>
                <pre class="dk-pre">{{ $delivery->response_body }}</pre>
            </section>
        @endif
    </div>
</div>
@endsection
