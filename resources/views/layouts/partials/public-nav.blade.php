<div class="vt-nav">
    <div class="vt-wrap">
        <nav class="vt-nav-row" aria-label="Navigasi utama">
            <x-brand />
            <div class="vt-nav-actions">
                <a href="{{ route('home') }}#produk" class="vt-nav-link vt-nav-link--wide">Produk</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="vt-nav-link">Admin</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="vt-btn vt-btn--ink">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="vt-nav-link">Login</a>
                    <a href="{{ $registerUrl ?? route('register') }}" class="vt-btn vt-btn--ink">Daftar</a>
                @endauth
            </div>
        </nav>
    </div>
</div>
