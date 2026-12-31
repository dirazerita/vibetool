@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<header class="dk-head">
    <div>
        <h1 class="dk-heading">Admin Dashboard</h1>
        <p>Ringkasan seluruh penjualan di VibeTool.Id.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus" /> Tambah produk</a>
</header>

<div class="dk-bento" style="margin-bottom:var(--vt-gap)">
    <section class="dk-hero vt-aurora c-7">
        <div>
            <p class="dk-hero-label">Total Revenue</p>
            <p class="dk-hero-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('admin.commissions') }}" class="dk-glass">
            <x-icon name="coin" />
            <span>Total Komisi Dibayar</span>
            <strong>Rp {{ number_format($totalCommissions, 0, ',', '.') }}</strong>
        </a>
    </section>

    <x-week-chart :sales="$weeklySales" :href="route('admin.orders')" unit="pesanan" class="c-5" />

    <a href="{{ route('admin.orders') }}" class="dk-stat-card dk-stat-card--lime c-3">
        <span class="dk-stat-icon"><x-icon name="clipboard" /></span>
        <div>
            <div class="dk-stat-label">Pesanan Sukses</div>
            <div class="dk-stat-value">{{ number_format($totalOrders, 0, ',', '.') }}</div>
        </div>
    </a>
    <a href="{{ route('admin.members') }}" class="dk-stat-card c-3">
        <span class="dk-stat-icon"><x-icon name="members" /></span>
        <div>
            <div class="dk-stat-label">Total Member</div>
            <div class="dk-stat-value">{{ number_format($totalMembers, 0, ',', '.') }}</div>
        </div>
    </a>
    <a href="{{ route('admin.products.index') }}" class="dk-stat-card c-3">
        <span class="dk-stat-icon"><x-icon name="box" /></span>
        <div>
            <div class="dk-stat-label">Total Produk</div>
            <div class="dk-stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
        </div>
    </a>
    <a href="{{ route('admin.withdrawals') }}" class="dk-stat-card c-3 {{ $pendingWithdrawals ? 'vt-grain' : '' }}">
        <span class="dk-stat-icon"><x-icon name="clock" /></span>
        <div>
            <div class="dk-stat-label">Penarikan Pending</div>
            <div class="dk-stat-value">{{ number_format($pendingWithdrawals, 0, ',', '.') }}</div>
        </div>
    </a>
</div>

<div class="dk-table">
    <div class="dk-card-head dk-row-between">
        <h2 class="dk-tile-title">Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders') }}" class="dk-link">Semua pesanan <x-icon name="arrow" /></a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Pesanan</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Affiliator</th>
                <th class="text-right">Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
            <tr>
                <td class="dk-lead"><div class="dk-cell"><strong>#{{ $order->id }}</strong><small class="dk-num">{{ $order->created_at->format('d M Y H:i') }}</small></div></td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>
                    <div class="dk-cell">
                        <span>{{ $order->product->title ?? '-' }}</span>
                        @if($order->coupon_code)<span class="dk-badge dk-badge--violet">{{ $order->coupon_code }}</span>@endif
                    </div>
                </td>
                <td class="dk-text">{{ $order->affiliate->name ?? '-' }}</td>
                <td class="dk-num text-right"><strong>Rp {{ number_format($order->amount, 0, ',', '.') }}</strong></td>
                <td><x-status :value="$order->status"/></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dk-empty">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
