@extends('layouts.dashboard')
@section('title', 'Detail Member Tim')

@section('content')
@php $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.'); @endphp
<div class="dk-head">
    <div>
        <a href="{{ route('dashboard.team') }}" class="dk-back"><x-icon name="back"/>Kembali ke Tim / Downline</a>
        <h1>{{ $member->name }}</h1>
        <p>{{ $member->email }}, bergabung {{ $member->created_at->format('d M Y') }}</p>
        <div class="dk-tags mt-2"><span class="dk-badge {{ $isDirect ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $isDirect ? 'Tim Langsung' : 'Downline Tim' }}</span></div>
    </div>
    @if($member->whatsapp_number)
        <a href="https://wa.me/{{ $member->whatsapp_number }}" target="_blank" rel="noopener" class="dk-btn dk-btn-primary"><x-icon name="chat"/>Hubungi via WhatsApp</a>
    @endif
</div>

<div class="dk-grid-4 mb-4">
    <div class="dk-stat-card dk-stat-card--lime">
        <p class="dk-stat-label">Komisi untuk Anda</p>
        <p class="dk-stat-value">{{ $rp($commissionForViewer) }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Penjualan (sbg Affiliator)</p>
        <p class="dk-stat-value">{{ $salesCount }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Omzet Penjualan</p>
        <p class="dk-stat-value">{{ $rp($salesRevenue) }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Produk Dibeli</p>
        <p class="dk-stat-value">{{ $purchases->count() }}</p>
    </div>
</div>

<section class="dk-table mb-4">
    <div class="dk-card-head"><h2 class="dk-tile-title">Produk yang Dibeli</h2></div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th class="text-right">Jumlah</th>
                <th class="text-right">Komisi untuk Anda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $order)
                @php $oc = optional($commissionByOrder->get($order->id))->sum('amount') ?? 0; @endphp
                <tr>
                    <td class="dk-num dk-text">{{ \Illuminate\Support\Carbon::parse($order->paid_at ?? $order->created_at)->format('d M Y') }}</td>
                    <td>{{ $order->product->title ?? 'Produk dihapus' }}</td>
                    <td class="dk-num text-right">{{ $rp($order->amount) }}</td>
                    <td class="dk-num text-right {{ $oc > 0 ? 'dk-pos' : 'dk-text-muted' }}">{{ $oc > 0 ? $rp($oc) : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="dk-empty">Member ini belum membeli produk apa pun. Saatnya follow-up!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>

<section class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Downline dari {{ $member->name }} ({{ $subDownlines->count() }})</h2></div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Bergabung</th>
                <th>Penjualan</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subDownlines as $sub)
                <tr>
                    <td><strong>{{ $sub->name }}</strong></td>
                    <td class="dk-text">{{ $sub->email }}</td>
                    <td class="dk-num dk-text">{{ $sub->created_at->format('d M Y') }}</td>
                    <td>{{ $sub->total_sales }}</td>
                    <td class="text-right"><a href="{{ route('dashboard.team.show', $sub->id) }}" class="dk-act">Lihat detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="dk-empty">Belum punya downline.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
