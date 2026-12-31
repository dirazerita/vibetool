@extends('layouts.admin')
@section('title', 'Detail Kupon')

@section('content')
@php $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.'); @endphp
<div class="dk-head">
    <div>
        <a href="{{ route('admin.coupons.index') }}" class="dk-back"><x-icon name="back"/>Kelola Kupon</a>
        <h1>{{ $coupon->code }}</h1>
        <p>{{ $coupon->name }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button type="button" class="dk-btn dk-btn-outline" data-copy="{{ $coupon->code }}"><x-icon name="copy"/><span>Salin kode</span></button>
        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="dk-btn dk-btn-primary"><x-icon name="edit"/>Edit</a>
    </div>
</div>

<div class="dk-split dk-split--flip">
    <div class="dk-stack">
        <section class="dk-card dk-pad">
            <dl class="dk-rows">
                <div><dt>Status</dt><dd><span class="dk-badge {{ $coupon->is_active ? 'dk-badge--green' : '' }}">{{ $coupon->is_active ? 'Aktif' : 'Nonaktif' }}</span></dd></div>
                <div><dt>Diskon</dt><dd>{{ $coupon->discount_type === 'percent' ? (float) $coupon->discount_value . '%' : $rp($coupon->discount_value) }}</dd></div>
                <div><dt>Min. pembelian</dt><dd>{{ $coupon->min_purchase > 0 ? $rp($coupon->min_purchase) : 'Tidak ada' }}</dd></div>
                <div><dt>Dipakai</dt><dd>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' dari ' . $coupon->max_uses : ' kali' }}</dd></div>
                <div><dt>Berakhir</dt><dd>{{ $coupon->expired_at ? $coupon->expired_at->format('d M Y H:i') : 'Tidak terbatas' }}</dd></div>
            </dl>
        </section>
        <section class="dk-card dk-pad">
            <h2 class="dk-tile-title">Produk</h2>
            @if($coupon->products->isEmpty())
                <p class="dk-hint">Berlaku untuk semua produk.</p>
            @else
                <ul class="dk-sublist mt-3">
                    @foreach($coupon->products as $product)<li><strong>{{ $product->title }}</strong><span>{{ $rp($product->price) }}</span></li>@endforeach
                </ul>
            @endif
        </section>
        <section class="dk-card dk-pad">
            <h2 class="dk-tile-title">Member</h2>
            @if($coupon->members->isEmpty())
                <p class="dk-hint">Semua member dapat memakai kupon ini.</p>
            @else
                <ul class="dk-sublist mt-3">
                    @foreach($coupon->members as $member)<li><a href="{{ route('admin.members.show', $member) }}">{{ $member->name }}</a><span>{{ $member->email }}</span></li>@endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="dk-table">
        <div class="dk-card-head"><h2 class="dk-tile-title">Riwayat Penggunaan</h2></div>
        <table>
            <thead>
                <tr>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usedOrders as $order)
                <tr>
                    <td class="dk-lead"><div class="dk-cell"><strong>{{ $order->user->name ?? '-' }}</strong><small>{{ $order->created_at->format('d M Y H:i') }}</small></div></td>
                    <td>{{ $order->product->title ?? '-' }}</td>
                    <td class="dk-num text-right dk-neg">-{{ $rp($order->discount_amount) }}</td>
                    <td class="dk-num text-right"><strong>{{ $rp($order->amount) }}</strong></td>
                    <td><x-status :value="$order->status"/></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="dk-empty">Belum ada yang memakai kupon ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
