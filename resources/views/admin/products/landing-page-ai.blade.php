@extends('layouts.admin')
@section('title', 'Landing Page AI - ' . $product->title)

@section('content')
@include('shared.product-tabs', ['area' => 'admin', 'on' => 'ai'])

@php
    $hasAi = (bool) $landingPage?->ai_html;
    $isLive = $hasAi && $landingPage->use_full_html && $landingPage->is_published && $landingPage->full_html === $landingPage->ai_html;
@endphp
<div x-data="lpAi()" class="dk-stack">
    <section class="dk-card dk-pad">
        <div class="dk-row-between">
            <div>
                <h2 class="dk-tile-title">Landing Page hasil AI</h2>
                @if($landingPage?->ai_generated_at)
                    <p class="dk-hint">Dibuat {{ \Illuminate\Support\Carbon::parse($landingPage->ai_generated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
                @else
                    <p class="dk-hint">Belum ada hasil AI untuk produk ini.</p>
                @endif
                @if($hasAi)
                    <p class="mt-3"><span class="dk-badge {{ $isLive ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $isLive ? 'Sedang live' : 'Belum diterapkan atau sudah diubah manual' }}</span></p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                @if($hasAi)
                    <button type="button" @click="apply()" :disabled="busy" class="dk-btn dk-btn-outline">Terapkan sebagai LP Live</button>
                @endif
                <button type="button" @click="regenerate()" :disabled="busy || !falReady" class="dk-btn dk-btn-primary"><x-icon name="bulb"/><span x-text="busy ? 'Sedang membuat…' : '{{ $hasAi ? 'Generate Ulang' : 'Generate' }}'">{{ $hasAi ? 'Generate Ulang' : 'Generate' }}</span></button>
            </div>
        </div>
        @unless($falReady)
            <p class="dk-alert dk-alert-warning mt-5 mb-0">FAL.AI API Key belum diisi. Isi dulu di <a href="{{ route('admin.settings') }}" class="underline">Pengaturan, bagian AI Agent (FAL.AI)</a>.</p>
        @endunless
        <p x-show="message" x-cloak role="status" class="dk-alert mt-5 mb-0" :class="isError ? 'dk-alert-error' : 'dk-alert-info'" x-text="message"></p>
    </section>

    @if($hasAi)
        <section class="dk-card" style="padding: 8px">
            <iframe sandbox="" srcdoc="{{ $landingPage->ai_html }}" title="Preview landing page AI" style="display: block; width: 100%; height: 75vh; border: 0; border-radius: calc(var(--vt-r-tile) - 8px); background: #fff"></iframe>
        </section>
    @endif
</div>

<script>
function lpAi() {
    return {
        busy: false,
        message: null,
        isError: false,
        falReady: @json($falReady),
        async call(url, body) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(body || {}),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.ok) throw new Error(data.message || ('Gagal (HTTP ' + res.status + ')'));
            return data;
        },
        async run(url, progress, finished) {
            this.busy = true; this.message = progress; this.isError = false;
            try {
                await this.call(url);
                this.message = finished;
                setTimeout(() => window.location.reload(), 800);
            } catch (e) {
                this.isError = true; this.message = e.message; this.busy = false;
            }
        },
        regenerate() { return this.run('{{ route('admin.ai-agent.landing-page', $product) }}', 'AI sedang menyusun landing page baru. Ini bisa 1-2 menit…', 'Landing page baru selesai. Memuat ulang…'); },
        apply() { return this.run('{{ route('admin.products.landing-page-ai.apply', $product) }}', 'Menerapkan landing page…', 'Diterapkan. Landing page AI sekarang live.'); },
    };
}
</script>
@endsection
