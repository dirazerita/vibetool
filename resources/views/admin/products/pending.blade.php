@extends('layouts.admin')
@section('title', 'Produk Menunggu Persetujuan')

@section('content')
@php $types = ['software' => 'Software / Lisensi', 'free' => 'Produk Gratis']; @endphp
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('admin.products.index') }}"><x-icon name="back"/>Kelola Produk</a>
        <h1>Produk Menunggu Persetujuan</h1>
        <p>Produk upload member yang belum Anda tinjau.</p>
    </div>
</div>

@if($products->isEmpty())
    <div class="dk-card dk-empty">
        <p class="dk-sub">Tidak ada produk yang menunggu persetujuan</p>
        <p class="dk-hint">Semua produk member sudah ditinjau.</p>
    </div>
@else
    <div class="dk-stack">
        @foreach($products as $product)
            <article class="dk-card dk-pad dk-review">
                @if($product->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="" class="dk-thumb">
                @else
                    <span class="dk-thumb vt-grain" aria-hidden="true"></span>
                @endif

                <div>
                    <h2 class="dk-tile-title">{{ $product->title }}</h2>
                    <p class="dk-price"><strong>{{ $product->isFree() ? 'GRATIS' : 'Rp ' . number_format($product->price, 0, ',', '.') }}</strong><small>{{ $types[$product->product_type] ?? 'Produk Digital' }}</small></p>
                    <p class="dk-hint" style="overflow-wrap: anywhere">Disubmit {{ $product->created_at->diffForHumans() }} oleh <strong>{{ $product->creator->name ?? 'member terhapus' }}</strong>{{ $product->creator ? ' (' . $product->creator->email . ')' : '' }}</p>
                    @if($product->description)<p class="dk-hint dk-clamp">{{ $product->description }}</p>@endif
                </div>

                <div class="dk-review-actions">
                    <form method="POST" action="{{ route('admin.products.approve', $product) }}">
                        @csrf
                        <button type="submit" class="dk-btn dk-btn-success w-full"><x-icon name="check"/>Setujui</button>
                    </form>
                    <button type="button" class="dk-btn dk-btn-danger" aria-controls="reject-form-{{ $product->id }}" onclick="const f = document.getElementById('reject-form-{{ $product->id }}'); f.hidden = !f.hidden; if (!f.hidden) f.querySelector('textarea').focus()">Tolak</button>
                    <a href="{{ route('admin.products.edit', $product) }}" class="dk-btn dk-btn-outline">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="dk-btn dk-btn-soft w-full">Hapus</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.products.reject', $product) }}" id="reject-form-{{ $product->id }}" class="dk-inset p-4" hidden>
                    @csrf
                    <label for="reason-{{ $product->id }}" class="dk-label">Alasan Penolakan <span class="dk-optional">(opsional)</span></label>
                    <textarea name="rejection_reason" id="reason-{{ $product->id }}" rows="2" class="w-full dk-input" placeholder="Tuliskan alasan penolakan agar member bisa memperbaiki..."></textarea>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button type="submit" class="dk-btn dk-btn-danger">Konfirmasi Tolak</button>
                        <button type="button" onclick="this.closest('form').hidden = true" class="dk-btn dk-btn-outline">Batal</button>
                    </div>
                </form>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endif
@endsection
