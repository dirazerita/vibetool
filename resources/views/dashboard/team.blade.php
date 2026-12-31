@extends('layouts.dashboard')
@section('title', 'Tim / Downline')

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    $referralLink = url('/register?ref=' . $user->referral_code);
    $second = $downlines->sum(fn ($d) => $d->downlines->count());
    $preview = 4; // jumlah downline level 3 yang langsung terlihat per anggota
@endphp
<div class="dk-head">
    <div>
        <h1>Tim / Downline</h1>
        <p>Orang yang bergabung lewat link Anda, dan orang yang mereka ajak.</p>
    </div>
</div>

<div class="dk-bento mb-6">
    <div class="dk-hero vt-aurora c-6">
        <div class="dk-person">
            <span class="dk-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div>
                <strong>{{ $user->name }} (Anda)</strong>
                <small>{{ $user->email }}</small>
            </div>
        </div>
        <dl class="dk-duo">
            <div><dt>Penjualan Anda</dt><dd>{{ $userTotalSales }}</dd></div>
            <div><dt>Omzet Anda</dt><dd>{{ $rp($userTotalRevenue) }}</dd></div>
        </dl>
    </div>
    <div class="dk-stat-card c-3">
        <p class="dk-stat-label">Total Tim Langsung</p>
        <p class="dk-stat-value">{{ $downlines->count() }}</p>
    </div>
    <div class="dk-stat-card c-3">
        <p class="dk-stat-label">Total Semua Downline</p>
        <p class="dk-stat-value">{{ $downlines->count() + $second }}</p>
    </div>
</div>

@if($downlines->isEmpty())
    <div class="dk-card dk-pad">
        <h2 class="dk-tile-title">Belum ada downline</h2>
        <p class="dk-hint mb-4">Bagikan link referral Anda untuk merekrut member baru.</p>
        <div class="dk-copy" style="max-width: 560px">
            <code>{{ $referralLink }}</code>
            <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $referralLink }}"><x-icon name="copy"/><span>Salin link</span></button>
        </div>
    </div>
@else
    <div class="dk-row-between mb-3">
        <h2 class="dk-tile-title">Tim Langsung</h2>
        <p class="dk-meta">Total penjualan tim: {{ $downlines->sum('total_sales') + $downlines->sum(fn ($d) => $d->downlines->sum('total_sales')) }}</p>
    </div>
    <div class="dk-cards">
        @foreach($downlines as $member)
            <article class="dk-card dk-pad dk-team">
                <a href="{{ route('dashboard.team.show', $member->id) }}" class="dk-person" title="Lihat detail {{ $member->name }}">
                    <span class="dk-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                    <div>
                        <strong>{{ $member->name }}</strong>
                        <small>{{ $member->email }}</small>
                    </div>
                </a>
                <dl class="dk-rows">
                    <div><dt>Penjualan</dt><dd>{{ $member->total_sales }}</dd></div>
                    <div><dt>Omzet</dt><dd>{{ $rp($member->total_revenue ?? 0) }}</dd></div>
                    <div><dt>Bergabung</dt><dd>{{ $member->created_at->format('d M Y') }}</dd></div>
                </dl>
                @if($member->downlines->isNotEmpty())
                    <div>
                        <p class="dk-label">Downline {{ Str::before($member->name . ' ', ' ') }} ({{ $member->downlines->count() }})</p>
                        <ul class="dk-sublist">
                            @foreach($member->downlines->take($preview) as $sub)
                                <li><a href="{{ route('dashboard.team.show', $sub->id) }}">{{ $sub->name }}</a><span>{{ $sub->total_sales }} penjualan, {{ $rp($sub->total_revenue ?? 0) }}</span></li>
                            @endforeach
                        </ul>
                        @if($member->downlines->count() > $preview)
                            <a href="{{ route('dashboard.team.show', $member->id) }}" class="dk-link mt-2">Lihat {{ $member->downlines->count() - $preview }} lainnya</a>
                        @endif
                    </div>
                @endif
            </article>
        @endforeach
    </div>
@endif
@endsection
