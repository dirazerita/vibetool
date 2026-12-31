@extends('layouts.admin')
@section('title', 'Lisensi')

@section('content')
<div class="dk-head">
    <div>
        <h1>Manajemen Lisensi</h1>
        <p>Produk bertipe Software / Tool beserta kunci lisensinya.</p>
    </div>
</div>

@if($products->total() === 0)
    <div class="dk-card dk-empty">
        <p class="dk-sub">Belum ada produk bertipe software.</p>
        <p class="dk-hint">Ubah tipe produk menjadi "Software / Tool" di halaman edit produk, lalu lisensinya bisa dikelola di sini.</p>
    </div>
@else
    <div class="dk-table">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-right">Total Lisensi</th>
                    <th class="text-right">Sudah Diberikan</th>
                    <th class="text-right">Tersedia</th>
                    <th class="text-right">Order Lunas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                @php $waiting = $product->paid_orders - $product->assigned_licenses; @endphp
                <tr>
                    <td class="dk-lead">
                        <div class="dk-cell"><a href="{{ route('admin.licenses.show', $product) }}">{{ $product->title }}</a><small>Rp {{ number_format($product->price, 0, ',', '.') }}</small></div>
                    </td>
                    <td class="text-right">{{ number_format($product->total_licenses, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($product->assigned_licenses, 0, ',', '.') }}</td>
                    <td class="text-right"><strong class="{{ $product->available_licenses > 0 ? 'dk-pos' : 'dk-neg' }}">{{ number_format($product->available_licenses, 0, ',', '.') }}</strong></td>
                    <td class="text-right">
                        <div class="dk-cell dk-cell--end">
                            <span>{{ number_format($product->paid_orders, 0, ',', '.') }}</span>
                            @if($waiting > 0)<span class="dk-badge dk-badge--amber">{{ $waiting }} belum dapat</span>@endif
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
