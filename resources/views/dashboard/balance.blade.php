@extends('layouts.dashboard')
@section('title', 'Detail Saldo')

@section('content')
@php $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.'); @endphp
<div class="dk-head">
    <div>
        <h1>Detail Saldo</h1>
        <p>Rincian dari mana angka Saldo di dashboard datang.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="dk-btn dk-btn-outline"><x-icon name="back"/>Kembali ke Dashboard</a>
</div>

<div class="dk-bento mb-4">
    <div class="dk-hero vt-aurora c-6">
        <div>
            <p class="dk-hero-label">Saldo Saat Ini</p>
            <p class="dk-hero-value">{{ $rp($user->balance) }}</p>
            <p class="dk-hero-note">Saldo aktif yang siap ditarik.</p>
        </div>
        <div class="dk-hero-actions"><a href="{{ route('dashboard.withdrawals') }}" class="vt-btn vt-btn--lime">Tarik saldo</a></div>
    </div>
    <div class="dk-stat-card c-3">
        <div>
            <p class="dk-stat-label">Total Komisi Diterima</p>
            <p class="dk-hint mt-1">Komisi disetujui yang sudah masuk saldo.</p>
        </div>
        <p class="dk-stat-value">{{ $rp($totalApprovedCommission) }}</p>
    </div>
    <div class="dk-stat-card c-3">
        <div>
            <p class="dk-stat-label">Total Pernah Ditarik</p>
            <p class="dk-hint mt-1">Penarikan yang sudah dikirim ke rekening Anda.</p>
        </div>
        <p class="dk-stat-value">{{ $rp($totalWithdrawn) }}</p>
    </div>
</div>

@if($totalPendingCommission > 0 || $totalPendingWithdrawal > 0)
    <div class="dk-alert dk-alert-warning">
        @if($totalPendingCommission > 0)<p>Komisi yang belum disetujui: <strong>{{ $rp($totalPendingCommission) }}</strong></p>@endif
        @if($totalPendingWithdrawal > 0)<p>Permintaan penarikan yang menunggu persetujuan: <strong>{{ $rp($totalPendingWithdrawal) }}</strong></p>@endif
    </div>
@endif

<section class="dk-table mb-4">
    <div class="dk-card-head dk-row-between">
        <h2 class="dk-tile-title">Pemasukan (komisi yang masuk saldo)</h2>
        <a href="{{ route('dashboard.commissions') }}" class="dk-link">Lihat semua komisi</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Sumber</th>
                <th>Tipe</th>
                <th class="text-right">Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($commissions as $c)
                <tr>
                    <td class="dk-num dk-text">{{ $c->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $c->order->product->title ?? 'Produk dihapus' }}</td>
                    <td><x-status of="commission-type" :value="$c->type"/></td>
                    <td class="dk-num text-right dk-pos"><strong>+ {{ $rp($c->amount) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="dk-empty">Belum ada komisi yang masuk saldo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
{{ $commissions->links() }}

<section class="dk-table mt-4 mb-4">
    <div class="dk-card-head dk-row-between">
        <h2 class="dk-tile-title">Pengeluaran (penarikan)</h2>
        <a href="{{ route('dashboard.withdrawals') }}" class="dk-link">Halaman penarikan</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Status</th>
                <th class="text-right">Keluar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($withdrawals as $w)
                <tr>
                    <td class="dk-num dk-text">{{ $w->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $w->bank_name }}, {{ $w->bank_account }}</td>
                    <td><x-status of="withdrawal" :value="$w->status"/></td>
                    <td class="dk-num text-right dk-neg"><strong>- {{ $rp($w->amount) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="dk-empty">Belum ada penarikan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
{{ $withdrawals->links() }}
@endsection
