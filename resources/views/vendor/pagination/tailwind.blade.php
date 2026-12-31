{{-- Navigasi halaman untuk semua daftar. Nama file mengikuti view bawaan Laravel, jadi ->links() memakainya otomatis. --}}
@if ($paginator->hasPages())
    <nav class="dk-pages" aria-label="Navigasi halaman">
        <p>Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }}</p>
        <div>
            @if ($paginator->onFirstPage())
                <span class="dk-page is-off" aria-hidden="true"><x-icon name="back" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="dk-page" rel="prev" aria-label="Halaman sebelumnya"><x-icon name="back" /></a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="dk-page dk-page--num is-off" aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="dk-page is-on" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="dk-page dk-page--num" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="dk-page" rel="next" aria-label="Halaman berikutnya"><x-icon name="arrow" /></a>
            @else
                <span class="dk-page is-off" aria-hidden="true"><x-icon name="arrow" /></span>
            @endif
        </div>
    </nav>
@endif
