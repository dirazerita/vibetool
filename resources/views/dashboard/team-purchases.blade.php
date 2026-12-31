@extends('layouts.dashboard')
@section('title', 'Pembelian Tim')

@section('content')
@php $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.'); @endphp
<div class="dk-head">
    <div>
        <h1>Pembelian Tim</h1>
        <p>Lihat downline mana yang sudah membeli, produk yang mereka beli, dan komisi yang Anda hasilkan. Yang belum membeli bisa Anda follow-up.</p>
    </div>
</div>

<div class="dk-grid-4 mb-6">
    <div class="dk-stat-card dk-stat-card--lime">
        <p class="dk-stat-label">Komisi dari Tim</p>
        <p class="dk-stat-value">{{ $rp($teamCommission) }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Total Downline</p>
        <p class="dk-stat-value">{{ $totalDownlines }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Sudah Membeli</p>
        <p class="dk-stat-value">{{ $buyerCount }}</p>
    </div>
    <div class="dk-stat-card">
        <p class="dk-stat-label">Belum Membeli</p>
        <p class="dk-stat-value">{{ $nonBuyerCount }}</p>
    </div>
</div>

<div class="dk-tabs">
    <a href="{{ route('dashboard.team-purchases') }}" class="dk-tab {{ empty($filter) ? 'is-on' : '' }}">Semua <span class="dk-tab-n">{{ $totalDownlines }}</span></a>
    <a href="{{ route('dashboard.team-purchases', ['filter' => 'buyers']) }}" class="dk-tab {{ $filter === 'buyers' ? 'is-on' : '' }}">Sudah Membeli <span class="dk-tab-n">{{ $buyerCount }}</span></a>
    <a href="{{ route('dashboard.team-purchases', ['filter' => 'non_buyers']) }}" class="dk-tab {{ $filter === 'non_buyers' ? 'is-on' : '' }}">Perlu Follow-up <span class="dk-tab-n">{{ $nonBuyerCount }}</span></a>
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Downline</th>
                <th>Status</th>
                <th>Total Belanja</th>
                <th>Komisi Saya</th>
                <th>Pembelian Terakhir</th>
                <th>Produk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($downlines as $member)
                <tr x-data="{ open: false }">
                    <td>
                        <div><strong>{{ $member->name }}</strong>
                            <div class="dk-meta"><x-email :value="$member->email"/></div>
                            @if($member->whatsapp_number)
                                <a href="https://wa.me/{{ $member->whatsapp_number }}" target="_blank" rel="noopener" class="dk-act mt-1.5"><x-icon name="chat"/>WhatsApp</a>
                            @endif
                        </div>
                    </td>
                    <td><span class="dk-badge {{ $member->purchase_count > 0 ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $member->purchase_count > 0 ? 'Sudah membeli' : 'Perlu follow-up' }}</span></td>
                    <td class="dk-num">{{ $rp($member->total_spent) }}</td>
                    <td class="dk-num {{ $member->commission_earned > 0 ? 'dk-pos' : 'dk-text-muted' }}">{{ $rp($member->commission_earned) }}</td>
                    <td class="dk-num dk-text">{{ $member->last_purchase_at ? \Illuminate\Support\Carbon::parse($member->last_purchase_at)->format('d M Y') : '-' }}</td>
                    <td>
                        @if($member->purchase_count > 0)
                            <div>
                                <button type="button" @click="open = !open" :aria-expanded="open" class="dk-act" x-text="open ? 'Sembunyikan' : 'Lihat {{ $member->purchase_count }} produk'"></button>
                                <dl x-show="open" x-cloak class="dk-rows mt-2" style="min-width: 230px">
                                    @foreach($member->purchased_products as $p)
                                        <div>
                                            <dt class="text-left">{{ $p['title'] }}<small>{{ \Illuminate\Support\Carbon::parse($p['date'])->format('d M Y') }}@if($p['my_commission'] > 0), komisi {{ $rp($p['my_commission']) }}@endif</small></dt>
                                            <dd class="dk-num">{{ $rp($p['amount']) }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @else
                            <span class="dk-text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="dk-empty">
                        @if($filter === 'buyers')
                            Belum ada downline yang membeli.
                        @elseif($filter === 'non_buyers')
                            Semua downline Anda sudah membeli. Mantap!
                        @else
                            Belum ada downline. Bagikan link referral Anda untuk merekrut tim.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $downlines->links() }}</div>
@endsection
