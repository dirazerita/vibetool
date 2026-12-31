{{-- Kelola video tutorial satu produk, dipakai admin dan member. $product, $tutorials, $area (admin|dashboard). --}}
@php $base = "$area.products.video-tutorials"; @endphp
@include('shared.product-tabs', ['on' => 'video'])

<div class="dk-split dk-split--flip">
    <section class="dk-card dk-pad">
        <h2 class="dk-tile-title mb-4">Tambah Video Tutorial</h2>
        <form method="POST" action="{{ route("$base.store", $product) }}">
            @csrf
            <div class="dk-field">
                <label for="title" class="dk-label">Judul Video</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" class="w-full dk-input" required placeholder="Contoh: Cara Install Software">
                @error('title') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <div class="dk-field">
                <label for="video_url" class="dk-label">URL Video (YouTube)</label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url') }}" class="w-full dk-input" required placeholder="https://www.youtube.com/watch?v=...">
                @error('video_url') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <div class="dk-field">
                <label for="description" class="dk-label">Deskripsi <span class="dk-optional">(opsional)</span></label>
                <textarea name="description" id="description" rows="3" class="w-full dk-input" placeholder="Penjelasan singkat tentang isi video ini...">{{ old('description') }}</textarea>
                @error('description') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="dk-btn dk-btn-primary mt-5"><x-icon name="plus"/>Tambah Video</button>
        </form>
    </section>

    <div class="dk-cards">
        @forelse($tutorials as $index => $tutorial)
            <article class="dk-card dk-pad" x-data="{ editing: false }">
                <div x-show="!editing" class="dk-promo">
                    @if($tutorial->embed_url)
                        <iframe src="{{ $tutorial->embed_url }}" title="{{ $tutorial->title }}" class="dk-video" loading="lazy" allowfullscreen></iframe>
                    @endif
                    <div>
                        <div class="dk-row-between">
                            <h2 class="dk-tile-title">{{ $index + 1 }}. {{ $tutorial->title }}</h2>
                            <span class="dk-badge {{ $tutorial->is_active ? 'dk-badge--green' : 'dk-badge--red' }}">{{ $tutorial->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        @if($tutorial->description)<p class="dk-hint">{{ $tutorial->description }}</p>@endif
                        @unless($tutorial->embed_url)<p class="dk-hint"><a href="{{ $tutorial->video_url }}" target="_blank" rel="noopener" class="dk-link">{{ Str::limit($tutorial->video_url, 60) }}</a></p>@endunless
                    </div>
                    <div class="dk-promo-actions">
                        <button type="button" @click="editing = true" class="dk-act"><x-icon name="edit"/>Edit</button>
                        <form method="POST" action="{{ route("$base.toggle", [$product, $tutorial]) }}">
                            @csrf
                            <button type="submit" class="dk-act">{{ $tutorial->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route("$base.destroy", [$product, $tutorial]) }}" onsubmit="return confirm('Hapus video tutorial ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--red">Hapus</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak method="POST" action="{{ route("$base.update", [$product, $tutorial]) }}">
                    @csrf @method('PUT')
                    <div class="dk-field">
                        <label for="title-{{ $tutorial->id }}" class="dk-label">Judul Video</label>
                        <input type="text" name="title" id="title-{{ $tutorial->id }}" value="{{ $tutorial->title }}" class="w-full dk-input" required>
                    </div>
                    <div class="dk-field">
                        <label for="video_url-{{ $tutorial->id }}" class="dk-label">URL Video</label>
                        <input type="url" name="video_url" id="video_url-{{ $tutorial->id }}" value="{{ $tutorial->video_url }}" class="w-full dk-input" required>
                    </div>
                    <div class="dk-field">
                        <label for="description-{{ $tutorial->id }}" class="dk-label">Deskripsi</label>
                        <textarea name="description" id="description-{{ $tutorial->id }}" rows="3" class="w-full dk-input">{{ $tutorial->description }}</textarea>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-5">
                        <button type="submit" class="dk-btn dk-btn-primary">Simpan</button>
                        <button type="button" @click="editing = false" class="dk-btn dk-btn-outline">Batal</button>
                    </div>
                </form>
            </article>
        @empty
            <div class="dk-card dk-empty">
                <p class="dk-sub">Belum ada video tutorial untuk produk ini</p>
                <p class="dk-hint">Tambahkan video agar member bisa belajar cara menggunakan produk ini.</p>
            </div>
        @endforelse
    </div>
</div>
