@extends('layouts.public')
@section('title', 'Pembayaran Berhasil - VibeTool.Id')

@section('content')
<div class="vt-wrap">
    <section class="vt-tile vt-grain vt-done">
        <span class="vt-done-ico"><x-icon name="check" /></span>
        <h1>Terima Kasih!</h1>
        <p>Pesanan Anda sedang diproses. Anda akan menerima link download setelah pembayaran dikonfirmasi.</p>

        @if($order->isPaid() && $order->download_token)
            <a href="{{ route('download', $order->download_token) }}" class="vt-btn vt-btn--ink vt-btn--lg"><x-icon name="download" /> Download Produk</a>
        @else
            <div class="vt-alert vt-alert-warning">Menunggu konfirmasi pembayaran. Silakan cek email Anda untuk link download.</div>
        @endif

        <a href="{{ route('home') }}" class="vt-btn vt-btn--text" style="color: inherit;">Kembali ke Beranda</a>
    </section>
</div>
@endsection
