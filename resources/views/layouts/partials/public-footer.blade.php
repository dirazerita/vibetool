<footer class="vt-foot">
    <div class="vt-wrap">
        <div class="vt-foot-tile vt-aurora">
            <img src="{{ asset('logo.png') }}" alt="VibeTool.Id" class="vt-foot-logo" width="512" height="512" loading="lazy" decoding="async">
            <div class="vt-foot-links">
                <a href="{{ route('home') }}#produk">Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ $registerUrl ?? route('register') }}">Daftar</a>
                @endauth
            </div>
            <div class="vt-foot-base">
                <span>&copy; {{ date('Y') }} VibeTool.Id. Marketplace Produk Digital.</span>
                <span class="vt-pill"><x-icon name="shield" /> Pembayaran Aman</span>
            </div>
        </div>
    </div>
</footer>
