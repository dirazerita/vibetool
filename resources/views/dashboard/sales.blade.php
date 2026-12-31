@extends('layouts.dashboard')
@section('title', 'Detail Penjualan')

@section('content')
@php $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.'); @endphp
<div class="dk-head">
    <div>
        <h1>Detail Penjualan</h1>
        <p>Rincian dari mana angka Total Penjualan di dashboard datang.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="dk-btn dk-btn-outline"><x-icon name="back"/>Kembali ke Dashboard</a>
</div>

<div class="dk-grid-3 mb-4">
    <div class="dk-stat-card dk-stat-card--lime">
        <p class="dk-stat-label">Total Order Penjualan</p>
        <p class="dk-stat-value">{{ $totalSales }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Total Omset Penjualan</p>
        <p class="dk-stat-value">{{ $rp($totalRevenue) }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Total Komisi Anda</p>
        <p class="dk-stat-value">{{ $rp($totalCommission) }}</p>
    </div>
</div>

<section class="dk-table mb-4">
    <div class="dk-card-head dk-split-head">
        <div>
            <h2 class="dk-tile-title">Penjualan dari Downline</h2>
            <p class="dk-hint">Order lunas (bukan produk gratis) saat Anda menjadi affiliate langsung (Level 1) atau upline dari affiliate (Level 2). Menghasilkan Komisi Langsung dan Bonus Upline.</p>
        </div>
        <dl class="dk-duo">
            <div><dt>Order</dt><dd>{{ $downlineCount }}</dd></div>
            <div><dt>Komisi Anda</dt><dd class="dk-pos">{{ $rp($downlineCommission) }}</dd></div>
        </dl>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Sumber</th>
                <th class="text-right">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($downlineSales as $order)
                <tr>
                    <td class="dk-num dk-text">{{ $order->created_at->format('d M Y') }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>{{ $order->product->title ?? '-' }}</td>
                    <td>
                        @if($order->affiliate_id == $user->id)
                            <span class="dk-badge dk-badge--green">L1 (Direct)</span>
                        @elseif($order->upline_id == $user->id)
                            <span class="dk-badge dk-badge--blue">L2 (Upline)</span>
                        @endif
                    </td>
                    <td class="dk-num text-right">{{ $rp($order->amount) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="dk-empty">Belum ada penjualan dari downline.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
{{ $downlineSales->links() }}

@if($isVendor)
    <section class="dk-table mt-4 mb-4">
        <div class="dk-card-head dk-split-head">
            <div>
                <h2 class="dk-tile-title">Penjualan Produk Saya (di luar Downline)</h2>
                <p class="dk-hint">Order lunas untuk produk yang Anda upload sendiri, dibeli oleh orang yang bukan downline Anda. Menghasilkan komisi Sebagai Pembuat (creator share).</p>
            </div>
            <dl class="dk-duo">
                <div><dt>Order</dt><dd>{{ $externalCount }}</dd></div>
                <div><dt>Komisi Pembuat</dt><dd class="dk-pos">{{ $rp($externalCommission) }}</dd></div>
            </dl>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Produk Saya</th>
                    <th>Affiliate</th>
                    <th class="text-right">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($externalSales ?? [] as $order)
                    <tr>
                        <td class="dk-num dk-text">{{ $order->created_at->format('d M Y') }}</td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ $order->product->title ?? '-' }}</td>
                        <td class="dk-text">{{ $order->affiliate->name ?? '-' }}</td>
                        <td class="dk-num text-right">{{ $rp($order->amount) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="dk-empty">{{ $externalSales ? 'Belum ada penjualan produk Anda di luar downline.' : 'Anda belum punya produk yang aktif.' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
    @if($externalSales){{ $externalSales->links() }}@endif
@endif
@endsection
