@extends('layouts.admin')
@section('title', 'Bagian Pembuat Produk')

@section('content')
<div class="dk-head">
    <div>
        <h1>Bagian Pembuat Produk</h1>
        <p>Persentase yang diterima member pembuat setiap kali produknya terjual. Dibayar terpisah dari komisi affiliate dan bonus upline. Isi 0 kalau pembuat tidak mendapat bagian.</p>
        @if($search)<a href="{{ route('admin.creator-shares.index') }}" class="dk-link mt-2">Hapus pencarian</a>@endif
    </div>
    <form method="GET" action="{{ route('admin.creator-shares.index') }}" class="dk-search" role="search">
        <input type="search" name="q" value="{{ $search }}" placeholder="Produk atau nama pembuat..." aria-label="Cari produk atau pembuat" class="dk-input">
        <button type="submit" class="dk-btn dk-btn-primary">Cari</button>
    </form>
</div>

@error('creator_share_percent')<div class="dk-alert dk-alert-error" role="alert">{{ $message }}</div>@enderror

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Pembuat</th>
                <th>Status</th>
                <th>Bagian Pembuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell">
                        <strong>{{ $product->title }}</strong>
                        <small>{{ (float) $product->price > 0 ? 'Rp ' . number_format($product->price, 0, ',', '.') : 'Gratis' }}</small>
                    </div>
                </td>
                <td>
                    <div class="dk-cell">
                        <span>{{ $product->creator->name ?? '-' }}</span>
                        @if($product->creator)<small><x-email :value="$product->creator->email"/></small>@endif
                    </div>
                </td>
                <td>
                    <div class="dk-tags">
                        <x-status of="approval" :value="$product->approval_status ?? '-'"/>
                        @unless($product->is_active)<span class="dk-badge">Nonaktif</span>@endunless
                    </div>
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.creator-shares.update', $product) }}" class="flex items-center gap-2">
                        @csrf @method('PUT')
                        @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                        @if(request('page'))<input type="hidden" name="page" value="{{ request('page') }}">@endif
                        <span class="dk-unit" data-unit="%">
                            <input type="number" name="creator_share_percent" step="0.01" min="0" max="100" value="{{ (float) $product->creator_share_percent }}" aria-label="Bagian pembuat {{ $product->title }} dalam persen" class="dk-input" required>
                        </span>
                        <button type="submit" class="dk-btn dk-btn-outline">Simpan</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="dk-empty">{{ $search ? 'Tidak ada produk yang cocok.' : 'Belum ada produk yang diupload member.' }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
