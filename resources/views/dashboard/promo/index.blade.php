@extends('layouts.dashboard')
@section('title', 'Promo & Share')

@section('content')
@php $referralLink = url('/register?ref=' . auth()->user()->referral_code); @endphp
<div class="dk-head">
    <div>
        <h1>Promo &amp; Share</h1>
        <p>Template promo siap pakai. Salin teksnya, atau bagikan langsung ke WhatsApp, Telegram, Facebook, dan lainnya.</p>
    </div>
</div>

<div class="dk-refer dk-refer--row vt-grain">
    <div>
        <h2 class="dk-tile-title">Link affiliate Anda sudah terpasang di setiap template</h2>
        <p>Siapa pun yang daftar dari link itu tercatat sebagai downline Anda.</p>
    </div>
    <div class="dk-copy">
        <code>{{ $referralLink }}</code>
        <button type="button" class="dk-btn dk-btn-primary" data-copy="{{ $referralLink }}"><x-icon name="copy"/> <span>Salin link</span></button>
    </div>
</div>

<div class="dk-tabs mt-6">
    <a href="{{ route('dashboard.promo.index', ['category' => 'member']) }}" class="dk-tab {{ $category === 'member' ? 'is-on' : '' }}">Promo Member <span class="dk-tab-n">{{ $counts['member'] }}</span></a>
    <a href="{{ route('dashboard.promo.index', ['category' => 'product']) }}" class="dk-tab {{ $category === 'product' ? 'is-on' : '' }}">Promo Produk <span class="dk-tab-n">{{ $counts['product'] }}</span></a>
</div>

<div class="dk-cards dk-cards--wide">
    @forelse($templates as $t)
        @php $shareMedia = collect($t['media'])->map(fn ($m) => ['url' => $m['url'], 'name' => $m['name'], 'mime' => $m['mime']])->values()->all(); @endphp
        <article class="dk-card dk-pad dk-promo">
            <div>
                <h2 class="dk-tile-title">{{ $t['title'] }}</h2>
                @if($t['category'] === 'product' && $t['product'])
                    <p class="dk-meta">Untuk produk: {{ $t['product']->title }}</p>
                @endif
            </div>
            @if(!empty($t['media']))
                <div class="dk-media">
                    @foreach($t['media'] as $m)
                        <figure>
                            @if($m['type'] === 'image')
                                <a href="{{ $m['url'] }}" target="_blank" rel="noopener"><img src="{{ $m['url'] }}" alt="{{ $m['name'] }}" loading="lazy"></a>
                            @else
                                <video src="{{ $m['url'] }}" controls preload="metadata" playsinline></video>
                            @endif
                            <figcaption>
                                <span>{{ $m['size'] }}</span>
                                <a href="{{ $m['url'] }}" download="{{ $m['name'] }}" class="dk-act"><x-icon name="download"/>Download</a>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif
            <div class="dk-copytext" id="promo-body-{{ $t['id'] }}" tabindex="0">{{ $t['body'] }}</div>
            <div class="dk-promo-actions">
                <button type="button" class="dk-btn dk-btn-primary" data-copy-from="promo-body-{{ $t['id'] }}"><x-icon name="copy"/> <span>Salin Teks</span></button>
                <button type="button" class="dk-btn dk-btn-outline share-btn" data-target="promo-body-{{ $t['id'] }}" data-media="{{ json_encode($shareMedia, JSON_UNESCAPED_SLASHES) }}"><x-icon name="megaphone"/> Bagikan</button>
                @if(!empty($t['media']))
                    <a href="{{ $t['media'][0]['url'] }}" download="{{ $t['media'][0]['name'] }}" class="dk-btn dk-btn-outline"><x-icon name="download"/> Download Media</a>
                @endif
            </div>
        </article>
    @empty
        <div class="dk-card dk-empty" style="grid-column: 1 / -1">Belum ada template promo untuk kategori ini. Tunggu admin menambahkan, atau coba kategori lain.</div>
    @endforelse
</div>

<div class="vt-modal" id="shareModal" role="dialog" aria-modal="true" aria-labelledby="shareTitle" hidden>
    <div class="vt-tile vt-modal-box">
        <h2 class="dk-tile-title" id="shareTitle">Bagikan ke</h2>
        <div class="dk-share">
            <a href="#" target="_blank" rel="noopener" data-platform="wa">
                <svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.768.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                WhatsApp
            </a>
            <a href="#" target="_blank" rel="noopener" data-platform="tg">
                <svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                Telegram
            </a>
            <a href="#" target="_blank" rel="noopener" data-platform="fb">
                <svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                Facebook
            </a>
            <a href="#" target="_blank" rel="noopener" data-platform="tw">
                <svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                Twitter / X
            </a>
            <a href="#" data-platform="email">
                <x-icon name="mail"/>
                Email
            </a>
            <button type="button" id="shareCopy">
                <x-icon name="copy"/>
                <span>Salin Saja</span>
            </button>
        </div>
        <p id="shareNote" hidden>Untuk WhatsApp atau Instagram di komputer, klik Download Media dulu, lalu lampirkan filenya setelah teksnya ditempel.</p>
        <button type="button" class="dk-btn dk-btn-outline w-full mt-5" data-close>Tutup</button>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('shareModal');
    const link = p => modal.querySelector('[data-platform=' + p + ']');

    // HP modern bisa mengirim teks dan file sekaligus lewat menu bagikan bawaan. true = sudah ditangani.
    async function shareNatively(text, media) {
        if (!navigator.share) return false;
        try {
            const files = [];
            if (navigator.canShare) {
                for (const m of media) {
                    const res = await fetch(m.url).catch(() => null);
                    if (!res || !res.ok) continue;
                    const blob = await res.blob();
                    files.push(new File([blob], m.name || 'media', { type: m.mime || blob.type }));
                }
            }
            await navigator.share(files.length && navigator.canShare({ files, text }) ? { files, text } : { text });
            return true;
        } catch (e) {
            return e && e.name === 'AbortError';
        }
    }

    document.querySelectorAll('.share-btn').forEach(btn => btn.addEventListener('click', async () => {
        const text = document.getElementById(btn.dataset.target).innerText;
        const media = JSON.parse(btn.dataset.media || '[]');
        if (await shareNatively(text, media)) return;

        const enc = encodeURIComponent(text);
        const page = (text.match(/https?:\/\/[^\s]+/) || [@js(url('/'))])[0]; // Facebook hanya menerima alamat halaman
        link('wa').href = 'https://wa.me/?text=' + enc;
        link('tg').href = 'https://t.me/share/url?url=&text=' + enc;
        link('fb').href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(page) + '&quote=' + enc;
        link('tw').href = 'https://twitter.com/intent/tweet?text=' + enc;
        link('email').href = 'mailto:?subject=' + encodeURIComponent(@js(config('app.name').', info menarik')) + '&body=' + enc;
        document.getElementById('shareCopy').dataset.copyFrom = btn.dataset.target;
        document.getElementById('shareNote').hidden = media.length === 0;
        modal.hidden = false;
        link('wa').focus();
    }));
})();
</script>
@endsection
