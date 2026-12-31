@extends('layouts.admin')
@section('title', 'Komisi Member')

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    $waiting = (float) ($summary['total_pending_payout'] ?? 0);
    $stats = [
        ['coin', 'Total Komisi', $rp($summary['total_commission'])],
        ['card', 'Komisi Dibayarkan', $rp($summary['total_paid_out'] ?? 0)],
        ['members', 'Member Ber-komisi', number_format($summary['total_members'], 0, ',', '.')],
        ['tag', 'Komisi Langsung', $rp($summary['total_direct'])],
        ['gift', 'Bonus Upline', $rp($summary['total_upline'])],
        ['box', 'Bagian Pembuat', $rp($summary['total_creator'] ?? 0)],
    ];
@endphp
<div class="dk-head">
    <div>
        <h1>Komisi Member</h1>
        <p>Komisi seluruh member, dan berapa yang sudah dicairkan.</p>
    </div>
</div>

<div class="dk-grid-3 mb-4">
    @foreach($stats as [$icon, $label, $value])
        <div class="dk-stat-card {{ $loop->first ? 'dk-stat-card--lime' : '' }}">
            <span class="dk-stat-icon"><x-icon :name="$icon"/></span>
            <div>
                <p class="dk-stat-label">{{ $label }}{{ $icon === 'card' && $waiting > 0 ? ' (menunggu ' . $rp($waiting) . ')' : '' }}</p>
                <p class="dk-stat-value">{{ $value }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th class="text-right">Total Komisi</th>
                <th class="text-right">Langsung</th>
                <th class="text-right">Bonus Upline</th>
                <th class="text-right">Pembuat</th>
                <th class="text-right">Dibayarkan</th>
                <th class="text-right">Saldo</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell">
                        <a href="{{ route('admin.commissions.show', $member) }}">{{ $member->name }}</a>
                        <small><x-email :value="$member->email"/></small>
                        @if($member->whatsapp_number)<small>{{ $member->whatsapp_number }}</small>@endif
                    </div>
                </td>
                <td class="text-right"><div class="dk-cell dk-cell--end"><strong class="dk-num">{{ $rp($member->total_commission) }}</strong><small>{{ $member->commissions_count }} transaksi</small></div></td>
                <td class="dk-num text-right">{{ $rp($member->direct_commission) }}</td>
                <td class="dk-num text-right">{{ $rp($member->upline_commission) }}</td>
                <td class="dk-num text-right">{{ $rp($member->creator_commission ?? 0) }}</td>
                <td class="dk-num text-right">{{ $rp($member->paid_out ?? 0) }}</td>
                <td class="dk-num text-right">{{ $rp($member->balance) }}</td>
                <td><a href="{{ route('admin.commissions.show', $member) }}" class="dk-act">Detail</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="dk-empty">Belum ada member yang menerima komisi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $members->links() }}</div>
@endsection
