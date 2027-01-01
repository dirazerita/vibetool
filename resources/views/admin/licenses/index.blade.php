@extends('layouts.admin')
@section('title', 'Lisensi')

@section('content')
<div class="dk-head">
    <div>
        <h1>Manajemen Lisensi</h1>
        <p>Pembeli produk Software / Tool otomatis mendapat kunci begitu pesanannya lunas. Klik Kelola untuk mengatur jumlah PC atau membuat kunci untuk keperluan lain.</p>
    </div>
    <a href="{{ route('admin.licenses.guide') }}" class="dk-btn dk-btn-outline"><x-icon name="book"/>Panduan lisensi</a>
</div>

@if($products->total() === 0)
    <div class="dk-card dk-empty">
        <p class="dk-sub">Belum ada produk bertipe software.</p>
        <p class="dk-hint mb-4">Ubah tipe produk menjadi "Software / Tool" di halaman edit produk, lalu lisensinya bisa dikelola di sini.</p>
        <a href="{{ route('admin.licenses.guide') }}" class="dk-btn dk-btn-primary"><x-icon name="book"/>Panduan lisensi</a>
    </div>
@else
    <div class="dk-table">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-right">PC per Lisensi</th>
                    <th class="text-right">Total Lisensi</th>
                    <th class="text-right">Terpakai</th>
                    <th class="text-right">Belum Dipakai</th>
                    <th class="text-right">Order Lunas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td class="dk-lead">
                        <div class="dk-cell"><a href="{{ route('admin.licenses.show', $product) }}">{{ $product->title }}</a><small>Rp {{ number_format($product->price, 0, ',', '.') }}</small><small>Slug: {{ $product->slug }}</small></div>
                    </td>
                    <td class="text-right">{{ max(1, (int) $product->max_devices) }}</td>
                    <td class="text-right">{{ number_format($product->total_licenses, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($product->total_licenses - $product->available_licenses, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($product->available_licenses, 0, ',', '.') }}</td>
                    <td class="text-right">
                        <div class="dk-cell dk-cell--end">
                            <span>{{ number_format($product->paid_orders, 0, ',', '.') }}</span>
                            @if($product->waiting_orders > 0)<span class="dk-badge dk-badge--amber">{{ $product->waiting_orders }} belum dapat</span>@endif
                        </div>
                    </td>
                    <td><a href="{{ route('admin.licenses.show', $product) }}" class="dk-act">Kelola</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endif
@endsection
