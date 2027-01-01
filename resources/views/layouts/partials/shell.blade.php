{{--
    Kerangka dashboard yang dipakai layout member dan admin.
    $homeUrl  : tujuan klik logo
    $panelTag : label kecil di samping logo (mis. "Admin") atau null
    $groups   : daftar menu ['Judul grup' => [[label, ikon, url, aktif, jumlah, 'alert'|null], ...]]
--}}
@php $me = auth()->user(); @endphp
<div class="dk-shell">
    <div class="dk-overlay" :class="sidebarOpen ? 'dk-open' : ''" @click="sidebarOpen = false"></div>

    <aside class="dk-sidebar" id="dk-sidebar" :class="sidebarOpen ? 'dk-open' : ''" @keydown.escape.window="sidebarOpen = false">
        <div class="dk-side-head">
            <x-brand :href="$homeUrl" />
            @if($panelTag)<span class="dk-tag">{{ $panelTag }}</span>@endif
        </div>

        <nav class="dk-nav" aria-label="Menu dashboard">
            @foreach($groups as $label => $items)
                @if(is_string($label))<p class="dk-nav-label">{{ $label }}</p>@endif
                @foreach($items as $item)
                    @php [$text, $icon, $url, $active, $count, $tone] = array_pad($item, 6, null); @endphp
                    <a href="{{ $url }}" class="dk-sidebar-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                        <x-icon :name="$icon" />
                        {{ $text }}
                        @if($count)<span class="dk-count {{ $tone === 'alert' ? 'dk-count--alert' : '' }}">{{ $count }}</span>@endif
                    </a>
                @endforeach
            @endforeach
        </nav>

        <div class="dk-side-foot">
            <div class="dk-me">
                @if($me->profile_photo)
                    <img src="{{ asset('storage/' . $me->profile_photo) }}" alt="" class="dk-me-photo">
                @else
                    <span class="dk-me-photo" aria-hidden="true">{{ strtoupper(substr($me->name, 0, 1)) }}</span>
                @endif
                <div>
                    <strong>{{ $me->name }}</strong>
                    <span>{{ $me->email }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dk-sidebar-link dk-sidebar-link--exit"><x-icon name="exit" /> Keluar</button>
            </form>
        </div>
    </aside>

    <div class="dk-main">
        <div class="dk-topbar">
            <div>
                <x-brand :href="$homeUrl" />
                @if($panelTag)<span class="dk-tag">{{ $panelTag }}</span>@endif
            </div>
            <button type="button" class="dk-menu-btn" @click="sidebarOpen = true" aria-controls="dk-sidebar"><x-icon name="menu" /> Menu</button>
        </div>
        <main class="dk-content">
            @foreach(['error', 'warning', 'success', 'info'] as $key)
                @if(session($key))
                    <div class="dk-alert dk-alert-{{ $key }}" role="{{ $key === 'error' ? 'alert' : 'status' }}">{{ session($key) }}</div>
                @endif
            @endforeach
            @yield('content')
        </main>
    </div>
</div>

<script>
/* Tabel yang tidak muat (HP, tablet) tampil sebagai kartu. Judul kolom disalin ke tiap sel supaya angkanya tetap jelas. */
(function () {
    var boxes = Array.from(document.querySelectorAll('.dk-table')).filter(function (box) { return box.querySelector('thead th'); });
    boxes.forEach(function (box) {
        var heads = box.querySelectorAll('thead th');
        box.querySelectorAll('tbody > tr').forEach(function (row) {
            var last = null;
            Array.from(row.children).forEach(function (cell, i) {
                if (cell.colSpan > 1) { cell.classList.add('is-wide'); row.classList.add('is-note'); return; }
                if (heads[i]) cell.dataset.label = heads[i].textContent.trim();
                if (!cell.textContent.trim() && !cell.querySelector('img, input, button, svg')) { cell.classList.add('is-blank'); return; }
                last = cell;
            });
            if (last) last.classList.add('is-last');
        });
    });
    var width = 0;
    var fit = function () {
        if (width === window.innerWidth) return;
        width = window.innerWidth;
        boxes.forEach(function (box) {
            box.classList.remove('is-cards');
            box.classList.toggle('is-cards', width < 768 || box.scrollWidth > box.clientWidth + 1);
        });
    };
    fit();
    window.addEventListener('resize', fit);
    if (document.fonts) document.fonts.ready.then(function () { width = 0; fit(); });
})();

/* Menu panjang: geser daftar supaya menu halaman ini langsung terlihat. */
(function () {
    var nav = document.querySelector('.dk-nav'), on = nav && nav.querySelector('.active');
    if (on) nav.scrollTop = on.offsetTop - nav.offsetTop - nav.clientHeight / 2 + on.clientHeight / 2;
})();

/* Jendela kecil (.vt-modal): tombol data-open="id" membuka; data-close, klik latar, atau Esc menutup. */
document.addEventListener('click', function (e) {
    var open = e.target.closest('[data-open]');
    if (open) {
        var box = document.getElementById(open.dataset.open);
        box.hidden = false;
        (box.querySelector('a, input:not([type=hidden]), select, textarea') || box.querySelector('button')).focus();
    } else if (e.target.closest('[data-close]') || e.target.classList.contains('vt-modal')) {
        e.target.closest('.vt-modal').hidden = true;
    }
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.vt-modal').forEach(function (box) { box.hidden = true; });
});

/* Konfirmasi: <form data-confirm="Hapus member X?">. Nama ditaruh di atribut, bukan di dalam kode JS, supaya tanda kutip di nama tidak merusaknya. */
document.addEventListener('submit', function (e) {
    if (e.target.dataset.confirm && !window.confirm(e.target.dataset.confirm)) e.preventDefault();
});

/* Slug dari judul produk, sama dengan Str::slug di server. Dipakai formulir produk dan panduan lisensi. */
function slugFromTitle(title) {
    return title.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[\u2010-\u2015_]+/g, '-').replace(/@/g, '-at-').toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '').replace(/[\s-]+/g, '-').replace(/^-|-$/g, '');
}

/* Tombol salin: <button data-copy="teks"><span>Salin</span></button>, atau data-copy-from="id elemen atau isian yang disalin". */
document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-copy], [data-copy-from]');
    if (!btn) return;
    var from = document.getElementById(btn.dataset.copyFrom);
    var text = from ? from.value || from.innerText : btn.dataset.copy;
    var label = btn.querySelector('span') || btn;
    var done = function () {
        btn.dataset.label = btn.dataset.label || label.textContent;
        label.textContent = 'Tersalin';
        clearTimeout(btn.copyTimer);
        btn.copyTimer = setTimeout(function () { label.textContent = btn.dataset.label; }, 1800);
    };
    var fallback = function () {
        var area = document.createElement('textarea');
        area.value = text;
        area.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(area);
        area.select();
        document.execCommand('copy');
        area.remove();
        done();
    };
    navigator.clipboard ? navigator.clipboard.writeText(text).then(done, fallback) : fallback();
});
</script>
