@extends('layouts.public')
@section('title', ($order->isPaid() ? 'Pembayaran Berhasil' : 'Menunggu Pembayaran') . ' - VibeTool.Id')

@section('content')
<div class="vt-wrap">
    <section class="vt-tile vt-grain vt-done">
        <span class="vt-done-ico"><x-icon name="check" /></span>
        <h1>Terima Kasih!</h1>
        @if($order->isPaid())
            <p>Pembayaran sudah diterima.{{ $order->license ? ' Kunci lisensinya ada di Lisensi Saya.' : '' }}</p>
            @if($order->license)
                <a href="{{ route('dashboard.licenses') }}" class="vt-btn vt-btn--ink vt-btn--lg"><x-icon name="key" /> Lihat Lisensi</a>
            @endif
            @if($order->download_token)
                <a href="{{ route('download', $order->download_token) }}" class="vt-btn {{ $order->license ? 'vt-btn--line' : 'vt-btn--ink' }} vt-btn--lg"><x-icon name="download" /> Download Produk</a>
            @endif
        @else
            <p>Pesanan Anda sudah tercatat. {{ $order->product?->isSoftware() ? 'Produk dan kunci lisensinya' : 'Produknya' }} otomatis tersedia begitu pembayarannya dikonfirmasi.</p>
            <div class="vt-alert vt-alert-warning">Menunggu konfirmasi pembayaran. Kalau Anda sudah membayar, muat ulang halaman ini sebentar lagi.</div>
        @endif

        <a href="{{ route('home') }}" class="vt-btn vt-btn--text" style="color: inherit;">Kembali ke Beranda</a>
    </section>
</div>
@endsection
