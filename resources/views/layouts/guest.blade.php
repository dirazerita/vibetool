@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>{{ $title ? $title . ' - VibeTool.Id' : 'VibeTool.Id' }}</title>
</head>
<body class="vt-body">
    <div class="vt-auth">
        <aside class="vt-auth-side vt-aurora">
            <a href="{{ route('home') }}" aria-label="Ke halaman depan VibeTool.Id">
                <img src="{{ asset('logo.png') }}" alt="VibeTool.Id" class="vt-auth-logo" width="512" height="512">
            </a>
            <div class="vt-auth-pitch">
                <p class="vt-auth-line">Marketplace Produk Digital</p>
                <p>Temukan produk digital berkualitas dan dapatkan komisi sebagai affiliator!</p>
            </div>
            <ul class="vt-glass-row">
                <li><x-icon name="download" /><strong>Produk digital</strong><span>Unduh dari menu Pembelian Saya.</span></li>
                <li><x-icon name="coin" /><strong>Komisi afiliasi</strong><span>Masuk ke saldo akun Anda.</span></li>
                <li><x-icon name="shield" /><strong>Lisensi</strong><span>Kelola perangkat dari dashboard.</span></li>
            </ul>
        </aside>

        <main class="vt-tile vt-auth-main">
            <div class="vt-auth-card">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
