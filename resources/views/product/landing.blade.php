@extends('layouts.public')
@section('title', $landingPage->hero_title . ' - VibeTool.Id')

@push('head')
    {{-- Font yang bisa dipilih pemilik produk di editor landing page. --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
@endpush

@php
    $registerUrl = route('register');
    if (session('ref_code')) {
        $registerUrl .= '?ref=' . urlencode(session('ref_code'));
    }
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $isFree = $product->isFree();
    $packages = $product->activePackages;
    $hasPackages = $packages->isNotEmpty();
    $defaultPackage = $hasPackages ? $packages->first() : null;
    $displayPrice = $hasPackages ? (float) $defaultPackage->price : (float) $product->price;
    $displayCompareAt = ! $hasPackages && $product->compare_at_price !== null && (float) $product->compare_at_price > $displayPrice
        ? (float) $product->compare_at_price
        : null;
    $ctaLabel = $isFree ? 'Dapatkan Gratis' : ('Beli Sekarang — ' . $rupiah($displayPrice));
    $ctaCheckoutUrl = null;
    if (! $isFree) {
        $ctaCheckoutUrl = $hasPackages
            ? route('checkout', $product->slug) . '?package_id=' . $defaultPackage->id
            : route('checkout', $product->slug);
    }
    $freeClaimUrl = $isFree ? route('free.claim', $product->slug) : null;

    $heroImage = $landingPage->hero_image ? asset('storage/' . $landingPage->hero_image) : null;
    $thumbUrl = $product->thumbnail ? asset('storage/' . $product->thumbnail) : null;
    $video = $landingPage->video_url;
    $gallery = $product->landingPageImages;
    $testimonials = $product->landingPageTestimonials;
@endphp

@section('content')
<div class="vt-wrap">
    <section class="vt-hero {{ $heroImage ? 'vt-hero--peek' : '' }}">
        <a href="{{ route('home') }}#produk" class="vt-pill vt-pill--link"><x-icon name="back" /> Semua produk</a>
        <h1 class="vt-hero-title" style="font-family: '{{ $landingPage->hero_title_font ?? 'Poppins' }}', sans-serif; font-size: min({{ $landingPage->hero_title_size ?? '48px' }}, 9.4vw); color: {{ $landingPage->hero_title_color ?? '#ffffff' }};">{{ $landingPage->hero_title }}</h1>
        @if($landingPage->hero_subtitle)
            <p class="vt-hero-sub" style="font-family: '{{ $landingPage->hero_subtitle_font ?? 'Poppins' }}', sans-serif; color: {{ $landingPage->hero_subtitle_color ?? '#e2e8f0' }};">{{ $landingPage->hero_subtitle }}</p>
        @endif
        <div class="vt-hero-actions">
            @include('product.partials.cta', ['class' => 'vt-btn--white vt-btn--lg'])
        </div>
        @if($heroImage)
            <div class="vt-panel vt-panel--media vt-panel--peek">
                <span class="vt-thumb">
                    <img src="{{ $heroImage }}" alt="" class="vt-thumb-fill" aria-hidden="true">
                    <img src="{{ $heroImage }}" alt="{{ $landingPage->hero_title }}" fetchpriority="high" decoding="async">
                </span>
            </div>
        @elseif($thumbUrl)
            <div class="vt-panel vt-panel--media vt-panel--square">
                <img src="{{ $thumbUrl }}" alt="{{ $product->title }}" fetchpriority="high" decoding="async">
            </div>
        @endif
    </section>
</div>

<div class="vt-wrap">
    <div class="vt-land">
        @if($video)
            <section class="vt-tile vt-video c-8" aria-label="Lihat Video">
                <iframe src="{{ \App\Helpers\VideoHelper::getEmbedUrl($video) }}" title="Video {{ $product->title }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </section>
        @endif

        @if($hasPackages && ! $isFree)
            <section class="vt-pkgs {{ $video ? 'c-4' : 'c-12' }}" aria-label="Pilih Paket">
                @foreach($packages as $pkg)
                    @php
                        $pkgDurationLabel = match($pkg->duration_type) {
                            '1_month' => '1 Bulan',
                            '6_months' => '6 Bulan',
                            '1_year' => '1 Tahun',
                            'lifetime' => 'Lifetime',
                            default => $pkg->duration_type,
                        };
                        $pkgHasCompare = $pkg->compare_at_price !== null && (float) $pkg->compare_at_price > (float) $pkg->price;
                        $isDefault = $pkg->id === $defaultPackage->id;
                    @endphp
                    <a href="{{ route('checkout', $product->slug) }}?package_id={{ $pkg->id }}" class="vt-tile vt-pkg {{ $isDefault ? 'vt-lime' : '' }}">
                        <span>
                            <strong>{{ $pkg->displayLabel() }}</strong>
                            <span class="vt-pkg-dur">Durasi: {{ $pkgDurationLabel }}</span>
                        </span>
                        <span class="vt-prod-foot">
                            <span class="vt-price">@if($pkgHasCompare)<s>{{ $rupiah($pkg->compare_at_price) }}</s>@endif{{ $rupiah($pkg->price) }}</span>
                            <span class="vt-go vt-go--text">Pilih <span class="sr-only">Paket {{ $pkg->displayLabel() }}</span><x-icon name="arrow" /></span>
                        </span>
                    </a>
                @endforeach
            </section>
        @else
            <section class="vt-tile vt-lime vt-buy {{ $video ? 'c-4 vt-buy--tall' : 'c-12' }}">
                <div>
                    <span class="vt-buy-label">Harga</span>
                    @if($isFree)
                        <strong class="vt-buy-price">Gratis</strong>
                        <p>Klaim langsung — login pakai akun VibeTool.Id kamu</p>
                    @else
                        @if($displayCompareAt !== null)<s>{{ $rupiah($displayCompareAt) }}</s>@endif
                        <strong class="vt-buy-price">{{ $rupiah($displayPrice) }}</strong>
                    @endif
                </div>
                @include('product.partials.cta', ['class' => 'vt-btn--ink vt-btn--lg', 'ctaLabel' => $isFree ? 'Dapatkan Gratis' : 'Beli Sekarang'])
            </section>
        @endif

        @if($landingPage->about_content)
            <section class="vt-tile vt-about c-12" style="background-color: {{ $landingPage->about_bg_color ?? '#ffffff' }}; color: {{ $landingPage->about_color ?? '#374151' }}; font-family: '{{ $landingPage->about_font ?? 'Poppins' }}', sans-serif;">
                <h2>Tentang Produk</h2>
                <div class="vt-prose">{!! $landingPage->about_content !!}</div>
            </section>
        @endif
    </div>
</div>

{{-- HTML kustom dari editor landing page. Latar gelapnya dipertahankan karena kode lama ditulis untuk latar itu. --}}
@if($landingPage->custom_html)
    <div class="vt-custom">{!! $landingPage->custom_html !!}</div>
@endif

<div class="vt-wrap">
    <div class="vt-land">
        @if($gallery->count() > 0)
            <section class="c-12">
                <div class="vt-sec"><h2>Galeri</h2></div>
                <div class="vt-gallery vt-gallery--{{ $gallery->count() >= 5 ? 'n' . (($gallery->count() - 5) % 4) : 's' . $gallery->count() }}">
                    @foreach($gallery as $image)
                        <figure>
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->caption ?? $product->title }}" loading="lazy" decoding="async">
                            @if($image->caption)<figcaption>{{ $image->caption }}</figcaption>@endif
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif

        @if($testimonials->count() > 0)
            <section class="vt-tile vt-testi c-12" style="background-color: {{ $landingPage->testimonial_bg_color ?? '#f9fafb' }};">
                <h2 style="color: {{ $landingPage->testimonial_title_color ?? '#111827' }};">Apa Kata Mereka</h2>
                <p style="color: {{ $landingPage->testimonial_title_color ?? '#111827' }};">Testimonial dari pengguna yang sudah merasakan manfaat produk ini.</p>
                <div class="vt-testi-grid">
                    @foreach($testimonials as $testimonial)
                        <figure>
                            <div class="vt-stars" role="img" aria-label="Rating {{ $testimonial->rating }} dari 5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="{{ $i <= $testimonial->rating ? 'on' : '' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                            </div>
                            <blockquote>{{ $testimonial->content }}</blockquote>
                            <figcaption>
                                @if($testimonial->avatar)
                                    <img src="{{ asset('storage/' . $testimonial->avatar) }}" alt="" loading="lazy" decoding="async">
                                @else
                                    <span>{{ strtoupper(substr($testimonial->name, 0, 1)) }}</span>
                                @endif
                                {{ $testimonial->name }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="vt-tile vt-grain vt-cta vt-cta--row vt-cta--bar c-12">
            <div>
                <h2>Siap untuk Memulai?</h2>
                <p>Dapatkan {{ $product->title }} sekarang dan mulai perjalanan Anda.</p>
            </div>
            @include('product.partials.cta', ['class' => 'vt-btn--ink vt-btn--lg'])
        </section>
    </div>
</div>
@endsection
