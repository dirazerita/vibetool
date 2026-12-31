@extends('layouts.admin')
@section('title', 'Detail Komisi - ' . $user->name)

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    $waiting = (float) ($stats['pending_payout'] ?? 0);
    $cards = [
        ['Total Komisi', $rp($stats['total'])],
        ['Dibayarkan' . ($waiting > 0 ? ' (menunggu ' . $rp($waiting) . ')' : ''), $rp($stats['paid_out'] ?? 0)],
        ['Jumlah Transaksi', number_format($stats['count'], 0, ',', '.')],
        ['Komisi Langsung', $rp($stats['direct'])],
        ['Bonus Upline', $rp($stats['upline'])],
        ['Bagian Pembuat', $rp($stats['creator'] ?? 0)],
    ];
@endphp
<div class="dk-head">
    <div>
        <a href="{{ route('admin.commissions') }}" class="dk-back"><x-icon name="back"/>Komisi Member</a>
        <h1>Komisi: {{ $user->name }}</h1>
        <p>{{ $user->email }}{{ $user->whatsapp_number ? ', ' . $user->whatsapp_number : '' }}</p>
    </div>
    <a href="{{ route('admin.members.show', $user) }}" class="dk-btn dk-btn-outline">Lihat member</a>
</div>

<div class="dk-grid-3 mb-4">
    @foreach($cards as [$label, $value])
        <div class="dk-stat-card {{ $loop->first ? 'dk-stat-card--lime' : '' }}">
            <p class="dk-stat-label">{{ $label }}</p>
            <p class="dk-stat-value">{{ $value }}</p>
        </div>
    @endforeach
</div>

<section class="dk-table mb-4">
    <div class="dk-card-head">
        <h2 class="dk-tile-title">Riwayat Pembayaran Komisi</h2>
        <p class="dk-hint">Pencairan komisi ke rekening member lewat penarikan.</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th class="text-right">Nominal</th>
                <th>Rekening Tujuan</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payouts as $payout)
            <tr>
                <td class="dk-num dk-text">{{ $payout->created_at->format('d M Y H:i') }}</td>
                <td class="dk-num text-right"><strong>{{ $rp($payout->amount) }}</strong></td>
                <td>{{ $payout->bank_name }}, {{ $payout->bank_account }}</td>
                <td>
                    @if($payout->status === 'approved')
                        <span class="dk-badge dk-badge--green">Disetujui (Dibayarkan)</span>
                    @else
                        <x-status of="withdrawal" :value="$payout->status"/>
                    @endif
                </td>
                <td class="dk-text">{{ $payout->note ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="dk-empty">Belum ada pencairan komisi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</section>

<section class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Rincian Komisi</h2></div>
    <table>
        <thead>
            <tr>
                <th>Pesanan</th>
                <th>Produk</th>
                <th>Pembeli</th>
                <th>Tipe</th>
                <th class="text-right">Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($commissions as $commission)
            <tr>
                <td class="dk-lead"><div class="dk-cell"><strong>#{{ $commission->order_id }}</strong><small class="dk-num">{{ $commission->created_at->format('d M Y H:i') }}</small></div></td>
                <td>{{ $commission->order->product->title ?? '-' }}</td>
                <td>{{ $commission->order->user->name ?? '-' }}</td>
                <td><x-status of="commission-type" :value="$commission->type"/></td>
                <td class="dk-num text-right"><strong>{{ $rp($commission->amount) }}</strong></td>
                <td><x-status of="commission" :value="$commission->status"/></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dk-empty">Tidak ada komisi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</section>
<div class="mt-4">{{ $commissions->links() }}</div>
@endsection
