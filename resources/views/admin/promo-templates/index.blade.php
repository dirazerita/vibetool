@extends('layouts.admin')
@section('title', 'Template Promo')

@section('content')
@php
    $all = ($category ?? '') === '' && ($status ?? '') === '' && ($source ?? '') === '';
    $approval = ['pending' => 'amber', 'approved' => 'green', 'rejected' => 'red'];
@endphp
<div class="dk-head">
    <div>
        <h1>Template Promo</h1>
        <p>Template promosi yang bisa disalin dan dibagikan member. Placeholder seperti {nama_member} dan {link_referral} terisi otomatis per member.</p>
    </div>
    <a href="{{ route('admin.promo-templates.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Buat Template</a>
</div>

<div class="dk-tabs">
    <a href="{{ route('admin.promo-templates.index') }}" class="dk-tab {{ $all ? 'is-on' : '' }}">Semua <span class="dk-tab-n">{{ $counts['all'] }}</span></a>
    <a href="{{ route('admin.promo-templates.index', ['status' => 'pending']) }}" class="dk-tab {{ ($status ?? '') === 'pending' ? 'is-on' : '' }}">Menunggu Review <span class="dk-tab-n {{ ($counts['pending'] ?? 0) > 0 ? 'dk-tab-n--due' : '' }}">{{ $counts['pending'] ?? 0 }}</span></a>
    <a href="{{ route('admin.promo-templates.index', ['source' => 'member']) }}" class="dk-tab {{ ($source ?? '') === 'member' ? 'is-on' : '' }}">Dari Member <span class="dk-tab-n">{{ $counts['member_submitted'] ?? 0 }}</span></a>
    <a href="{{ route('admin.promo-templates.index', ['category' => 'member']) }}" class="dk-tab {{ ($category ?? '') === 'member' ? 'is-on' : '' }}">Promo Member <span class="dk-tab-n">{{ $counts['member'] }}</span></a>
    <a href="{{ route('admin.promo-templates.index', ['category' => 'product']) }}" class="dk-tab {{ ($category ?? '') === 'product' ? 'is-on' : '' }}">Promo Produk <span class="dk-tab-n">{{ $counts['product'] }}</span></a>
</div>

@if($templates->isEmpty())
    <div class="dk-card dk-empty">Belum ada template promo. Klik <strong>Buat Template</strong> untuk membuat template pertama.</div>
@else
    <div class="dk-stack" style="gap: 10px">
        @foreach($templates as $t)
            <div class="dk-card dk-row">
                <div>
                    <h2 class="dk-sub">{{ $t->title }}</h2>
                    <p class="dk-hint" style="margin-top: 2px">{{ \Illuminate\Support\Str::limit(str_replace(["\r", "\n"], ' ', $t->body), 140) }}</p>
                    <div class="dk-tags mt-3">
                        <span class="dk-badge dk-badge--{{ $approval[$t->approval_status] ?? 'amber' }}">{{ $t->statusLabel() }}</span>
                        @unless($t->is_active)<span class="dk-badge">Nonaktif</span>@endunless
                        <span class="dk-badge">{{ $t->categoryLabel() }}{{ $t->category === 'product' && $t->product ? ': '.$t->product->title : '' }}</span>
                        @if($t->isMemberSubmitted())
                            <span class="dk-badge dk-badge--violet">Dari Member: {{ $t->creator->name ?? 'Unknown' }}</span>
                        @endif
                        @if(($t->media_count ?? 0) > 0)<span class="dk-badge">{{ $t->media_count }} media</span>@endif
                        <span class="dk-badge">Urutan {{ $t->order }}</span>
                    </div>
                    @if($t->approval_status === 'rejected' && $t->rejection_reason)
                        <p class="dk-err">Alasan ditolak: {{ $t->rejection_reason }}</p>
                    @endif
                </div>
                <div class="dk-row-actions">
                    @if($t->isPending() || $t->isRejected())
                        <form method="POST" action="{{ route('admin.promo-templates.approve', $t) }}">
                            @csrf
                            <button type="submit" class="dk-btn dk-btn-success dk-btn-sm">Setujui</button>
                        </form>
                    @endif
                    @if($t->isPending() || $t->isApproved())
                        <form method="POST" action="{{ route('admin.promo-templates.reject', $t) }}" onsubmit="const r = prompt('Alasan penolakan (akan dikirim ke member):'); if (!r) return false; this.rejection_reason.value = r;">
                            @csrf
                            <input type="hidden" name="rejection_reason" value="">
                            <button type="submit" class="dk-btn dk-btn-outline dk-btn-sm">Tolak</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.promo-templates.edit', $t) }}" class="dk-btn dk-btn-outline dk-btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.promo-templates.destroy', $t) }}" onsubmit="return confirm('Hapus template ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="dk-btn dk-btn-danger dk-btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

<div class="mt-5">{{ $templates->links() }}</div>
@endsection
