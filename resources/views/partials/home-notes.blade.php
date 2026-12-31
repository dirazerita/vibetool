{{-- Dua tile kecil bertumpuk di bento halaman depan. --}}
<div class="vt-stack">
    <div class="vt-tile vt-lime vt-note">
        <span class="vt-ico"><x-icon name="gift" /></span>
        @if($freeProducts->isNotEmpty())
            <div>
                <h3>Gratis dipakai</h3>
                <ul class="vt-links">
                    @foreach($freeProducts->take(2) as $free)
                        <li><a href="{{ route('product.show', $free->slug) }}">{{ $free->title }} <x-icon name="arrow" /></a></li>
                    @endforeach
                </ul>
            </div>
        @else
            <div>
                <h3>{{ $products->count() }} produk digital</h3>
                <p>Pilih yang paling cocok untuk bisnismu.</p>
            </div>
        @endif
    </div>
    <div class="vt-tile vt-note">
        <span class="vt-ico"><x-icon name="download" /></span>
        <div>
            <h3>Langsung masuk akun</h3>
            <p>Begitu pembayaran dikonfirmasi, produk ada di menu Pembelian Saya.</p>
        </div>
    </div>
</div>
