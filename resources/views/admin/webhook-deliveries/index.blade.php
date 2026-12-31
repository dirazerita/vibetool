@extends('layouts.admin')
@section('title', 'Riwayat Webhook: ' . $product->title)

@section('content')
<div class="dk-head">
    <div>
        <a href="{{ route('admin.products.edit', $product) }}" class="dk-back"><x-icon name="back"/>{{ $product->title }}</a>
        <h1>Riwayat Webhook</h1>
        <p style="overflow-wrap: anywhere">{{ $product->webhook_url ? 'Dikirim ke ' . $product->webhook_url : 'URL webhook belum diisi di halaman edit produk.' }}</p>
    </div>
</div>

@if($deliveries->isEmpty())
    <div class="dk-card dk-empty">
        <p class="dk-sub">Belum ada webhook yang dikirim.</p>
        <p class="dk-hint">Webhook dikirim otomatis saat lisensi terbit (<code>license.issued</code>), dicabut (<code>license.revoked</code>), atau diperpanjang (<code>license.renewed</code>).</p>
    </div>
@else
    <div class="dk-table">
        <table>
            <thead>
                <tr>
                    <th>Kiriman</th>
                    <th>Lisensi</th>
                    <th>Status</th>
                    <th>Percobaan</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveries as $delivery)
                <tr>
                    <td class="dk-lead"><div class="dk-cell"><strong>{{ $delivery->event }}</strong><small>#{{ $delivery->id }}</small></div></td>
                    <td class="{{ strlen($delivery->license->key ?? '') > 40 ? '' : 'dk-num' }}"><span class="dk-codebox">{{ $delivery->license->key ?? '-' }}</span></td>
                    <td>@include('admin.webhook-deliveries._result')</td>
                    <td>Ke-{{ $delivery->attempt }}</td>
                    <td class="dk-num dk-text">{{ ($delivery->delivered_at ?? $delivery->created_at)?->format('d M Y H:i') }}</td>
                    <td>
                        <div class="dk-row-actions">
                            <a href="{{ route('admin.products.webhook-deliveries.show', [$product, $delivery]) }}" class="dk-act">Detail</a>
                            @if($delivery->result === 'failed')
                                <form method="POST" action="{{ route('admin.products.webhook-deliveries.retry', [$product, $delivery]) }}">
                                    @csrf
                                    <button type="submit" class="dk-act dk-act--green">Kirim ulang</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $deliveries->links() }}</div>
@endif
@endsection
