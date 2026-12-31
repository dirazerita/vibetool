{{-- Tombol beli/klaim. $class: kelas tombol. --}}
@auth
    @if($isFree)
        <form method="POST" action="{{ $freeClaimUrl }}">
            @csrf
            <button type="submit" class="vt-btn {{ $class }}">{{ $ctaLabel }}</button>
        </form>
    @else
        <a href="{{ $ctaCheckoutUrl }}" class="vt-btn {{ $class }}">{{ $ctaLabel }}</a>
    @endif
@else
    <a href="{{ $registerUrl }}" class="vt-btn {{ $class }}">{{ $ctaLabel }}</a>
@endauth
