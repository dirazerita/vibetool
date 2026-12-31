@extends('layouts.dashboard')
@section('title', 'Dashboard')

@section('content')
@php $referralLink = url('/register?ref=' . $user->referral_code); @endphp
<header class="dk-head">
    <div>
        <h1 class="dk-heading">Halo, {{ Str::before($user->name . ' ', ' ') }}</h1>
        <p>Ringkasan saldo, komisi, dan penjualan Anda.</p>
    </div>
    <a href="{{ route('dashboard.promo.index') }}" class="dk-btn dk-btn-primary"><x-icon name="megaphone" /> Mulai promosi</a>
</header>

<div class="dk-bento">
    <section class="dk-hero vt-aurora c-7">
        <div>
            <p class="dk-hero-label">Saldo</p>
            <p class="dk-hero-value">Rp {{ number_format($user->balance, 0, ',', '.') }}</p>
            <p class="dk-hero-note">Komisi yang sudah disetujui dan siap ditarik.</p>
        </div>
        <div class="dk-hero-actions">
            <a href="{{ route('dashboard.withdrawals') }}" class="vt-btn vt-btn--lime">Tarik saldo</a>
            <a href="{{ route('dashboard.balance') }}" class="vt-btn vt-btn--glass">Rincian saldo</a>
        </div>
    </section>

    <x-week-chart :sales="$weeklySales" :href="route('dashboard.sales')" class="c-5" />

    <a href="{{ route('dashboard.commissions') }}" class="dk-stat-card dk-stat-card--lime c-3">
        <span class="dk-stat-icon"><x-icon name="coin" /></span>
        <div>
            <div class="dk-stat-label">Total Komisi</div>
            <div class="dk-stat-value">Rp {{ number_format($totalCommissions, 0, ',', '.') }}</div>
        </div>
    </a>
    <a href="{{ route('dashboard.commissions') }}" class="dk-stat-card c-3">
        <span class="dk-stat-icon"><x-icon name="clock" /></span>
        <div>
            <div class="dk-stat-label">Komisi Menunggu</div>
            <div class="dk-stat-value">Rp {{ number_format($pendingCommissions, 0, ',', '.') }}</div>
        </div>
    </a>

    <section class="dk-refer vt-grain c-6">
        <div>
            <h2 class="dk-tile-title">Kode Referral Anda</h2>
            <p>Teman yang mendaftar lewat link ini masuk ke tim Anda.</p>
        </div>
        <p class="dk-refer-code">{{ $user->referral_code }}</p>
        <div class="dk-copy">
            <code>{{ $referralLink }}</code>
            <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $referralLink }}"><x-icon name="copy" /> <span>Salin link</span></button>
        </div>
    </section>

    <a href="{{ route('dashboard.sales') }}" class="dk-stat-card c-3">
        <span class="dk-stat-icon"><x-icon name="bag" /></span>
        <div>
            <div class="dk-stat-label">Total Penjualan</div>
            <div class="dk-stat-value">{{ number_format($totalOrders, 0, ',', '.') }}</div>
        </div>
    </a>
    <a href="{{ route('dashboard.team') }}" class="dk-stat-card c-3">
        <span class="dk-stat-icon"><x-icon name="users" /></span>
        <div>
            <div class="dk-stat-label">Total Downline</div>
            <div class="dk-stat-value">{{ number_format($totalDownlines, 0, ',', '.') }}</div>
        </div>
    </a>
</div>

@if(!empty($welcomeModal))
    @php $isPendingOrder = $welcomeModal['type'] === 'pending_order'; @endphp
    <div id="welcomeModalBackdrop" class="vt-modal" role="dialog" aria-modal="true" aria-labelledby="welcome-title">
        <div class="vt-tile vt-modal-box">
            <p class="dk-meta" style="margin:0">Selamat datang, {{ $user->name }}!</p>
            <h3 id="welcome-title" style="margin-top:4px">{{ $isPendingOrder ? 'Pesanan Anda Menunggu Pembayaran' : 'Selesaikan Pembelian Anda' }}</h3>
            <p>
                @if($isPendingOrder)
                    Akun Anda sudah aktif. Lanjutkan pembayaran produk yang sudah Anda pesan supaya bisa langsung dipakai.
                @else
                    Akun Anda sudah aktif. Selesaikan pembelian produk yang tadi Anda pilih.
                @endif
            </p>

            <div class="dk-inset dk-mini" style="margin-top:18px">
                @if($welcomeModal['product']->thumbnail)
                    <img src="{{ asset('storage/' . $welcomeModal['product']->thumbnail) }}" alt="">
                @else
                    <span class="vt-grain"></span>
                @endif
                <div>
                    <strong>{{ $welcomeModal['product']->title }}</strong>
                    <b>Rp {{ number_format($welcomeModal['product']->price, 0, ',', '.') }}</b>
                    @if($isPendingOrder)
                        <small>Order #{{ $welcomeModal['order']->id }} &middot; {{ $welcomeModal['order']->created_at->format('d M Y H:i') }}</small>
                    @endif
                </div>
            </div>

            @if($isPendingOrder && $welcomeModal['order']->payment_proof)
                <div class="dk-alert dk-alert-warning" style="margin:12px 0 0">Bukti pembayaran sudah diupload. Pesanan sedang menunggu konfirmasi admin.</div>
            @endif

            <div class="vt-modal-actions">
                <a href="{{ $welcomeModal['cta_url'] }}" class="vt-btn vt-btn--ink vt-btn--block">{{ $welcomeModal['cta_label'] }}</a>
                <button type="button" class="vt-btn vt-btn--line vt-btn--block" onclick="document.getElementById('welcomeModalBackdrop').remove()">Nanti Saja</button>
            </div>
        </div>
    </div>
@endif
@endsection
