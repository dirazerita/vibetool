@extends('layouts.admin')
@section('title', 'Detail Member')

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    $isActive = $user->status === 'active';
    $stats = [
        ['Komisi Diterima', $rp(\App\Models\Commission::where('user_id', $user->id)->sum('amount'))],
        ['Total Belanja (Lunas)', $rp($user->orders()->where('status', 'paid')->sum('amount'))],
        ['Semua Pesanan', $user->orders()->count()],
        ['Pesanan Lunas', $user->orders()->where('status', 'paid')->count()],
        ['Downline', $user->downlines()->count()],
    ];
@endphp
<div class="dk-head">
    <div>
        <a href="{{ route('admin.members') }}" class="dk-back"><x-icon name="back"/>Semua Member</a>
        <h1>{{ $user->name }}</h1>
        <p>{{ $user->email }}{{ $user->whatsapp_number ? ', ' . $user->whatsapp_number : '' }}</p>
        <div class="dk-tags mt-2">
            <span class="dk-badge {{ $isActive ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $isActive ? 'Aktif' : 'Belum aktif' }}</span>
            <span class="dk-badge">Bergabung {{ $user->created_at->format('d M Y') }}</span>
            <span class="dk-badge">Upline: {{ $user->upline->name ?? 'tidak ada' }}</span>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        @if($isActive)
            <form method="POST" action="{{ route('admin.members.deactivate', $user) }}" data-confirm="Nonaktifkan {{ $user->name }}?">
                @csrf @method('PATCH')
                <button type="submit" class="dk-btn dk-btn-warning">Nonaktifkan</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.members.activate', $user) }}">
                @csrf @method('PATCH')
                <button type="submit" class="dk-btn dk-btn-success">Aktifkan</button>
            </form>
        @endif
        <a href="{{ route('admin.members.edit', $user) }}" class="dk-btn dk-btn-primary"><x-icon name="edit"/>Edit</a>
    </div>
</div>

<div class="dk-grid-5 mb-4">
    @foreach($stats as [$label, $value])
        <div class="dk-stat-card {{ $loop->first ? 'dk-stat-card--lime' : '' }}">
            <p class="dk-stat-label">{{ $label }}</p>
            <p class="dk-stat-value">{{ $value }}</p>
        </div>
    @endforeach
</div>

<section class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Riwayat Pembelian</h2></div>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Tanggal</th>
                <th class="text-right">Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td class="dk-lead"><strong>{{ $order->product->title ?? 'Produk dihapus' }}</strong></td>
                <td class="dk-num dk-text">{{ ($order->paid_at ?? $order->created_at)->format('d M Y H:i') }}</td>
                <td class="dk-num text-right">{{ $rp($order->amount) }}</td>
                <td><x-status :value="$order->status"/></td>
                <td>
                    @if($order->status === 'paid')
                        <form method="POST" action="{{ route('admin.orders.reverse-payment', $order) }}" data-confirm="Batalkan status LUNAS pesanan ini? Komisi dan lisensi akan dihapus.">
                            @csrf
                            <button type="submit" class="dk-act dk-act--red">Batalkan Lunas</button>
                        </form>
                    @elseif($order->status === 'pending')
                        <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}">
                            @csrf
                            <button type="submit" class="dk-act dk-act--green">Tandai Lunas</button>
                        </form>
                    @else
                        <span class="dk-text-muted">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="dk-empty">Belum ada pembelian.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</section>
<div class="mt-4">{{ $orders->links() }}</div>

<section class="dk-card dk-pad mt-4">
    <h2 class="dk-tile-title">Tim / Downline</h2>
    @if($member->downlines->isEmpty())
        <p class="dk-hint">Belum punya downline.</p>
    @else
        <p class="dk-hint mb-4">Downline langsung, beserta anggota di bawahnya.</p>
        <div class="dk-cards">
            @foreach($member->downlines as $direct)
                <div class="dk-inset p-4">
                    <a href="{{ route('admin.members.show', $direct) }}" class="dk-person">
                        <span class="dk-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($direct->name, 0, 1)) }}</span>
                        <div><strong>{{ $direct->name }}</strong><small>{{ $direct->downlines->count() }} downline</small></div>
                    </a>
                    @if($direct->downlines->isNotEmpty())
                        <ul class="dk-sublist mt-4">
                            @foreach($direct->downlines as $sub)<li><a href="{{ route('admin.members.show', $sub) }}">{{ $sub->name }}</a></li>@endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
