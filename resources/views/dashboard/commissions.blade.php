@extends('layouts.dashboard')
@section('title', 'Riwayat Komisi')

@section('content')
<div class="dk-head">
    <div>
        <h1>Riwayat Komisi</h1>
        <p>Komisi masuk ke saldo setelah statusnya Disetujui.</p>
    </div>
    <a href="{{ route('dashboard.balance') }}" class="dk-btn dk-btn-outline">Rincian saldo</a>
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Status</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($commissions as $commission)
                <tr>
                    <td class="dk-num dk-text">{{ $commission->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $commission->order->product->title ?? '-' }}</td>
                    <td><x-status of="commission-type" :value="$commission->type"/></td>
                    <td><x-status of="commission" :value="$commission->status"/></td>
                    <td class="dk-num text-right dk-pos"><strong>Rp {{ number_format($commission->amount, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="dk-empty">Belum ada komisi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $commissions->links() }}</div>
@endsection
