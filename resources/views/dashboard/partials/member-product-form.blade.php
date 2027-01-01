{{-- Formulir produk member. $product: null saat upload baru. --}}
@php
    $type = old('product_type', $product->product_type ?? 'digital');
    $duration = old('license_duration', $product->license_duration ?? 'lifetime');
@endphp

@if($errors->any())
    <div class="dk-alert dk-alert-error" role="alert">
        <ul class="list-disc pl-4">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $product ? route('dashboard.member-products.update', $product) : route('dashboard.member-products.store') }}" enctype="multipart/form-data">
    @csrf
    @if($product) @method('PUT') @endif

    <div class="dk-split">
        <section class="dk-card dk-pad">
            <div class="dk-field">
                <label for="title" class="dk-label">Judul Produk</label>
                <input type="text" name="title" id="title" value="{{ old('title', $product->title ?? '') }}" class="w-full dk-input" required>
                @error('title') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field">
                <label for="description" class="dk-label">Deskripsi</label>
                <textarea name="description" id="description" rows="6" class="w-full dk-input">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field">
                <label for="product_type" class="dk-label">Tipe Produk</label>
                <select name="product_type" id="product_type" class="w-full dk-input" required>
                    <option value="digital" @selected($type === 'digital')>Produk Digital (file/download)</option>
                    <option value="software" @selected($type === 'software')>Software / Tool (dengan lisensi)</option>
                    <option value="free" @selected($type === 'free')>Produk Gratis (Software via login akun)</option>
                </select>
                <p class="dk-hint" data-type="software">Setiap pembeli otomatis mendapat satu kunci. Software-nya harus memeriksa kunci itu, caranya ada di <a href="{{ route('dashboard.license-guide', array_filter(['produk' => $product?->slug])) }}" target="_blank" class="underline">panduan lisensi</a>.</p>
                <p class="dk-hint" data-type="free">Harga otomatis 0, member klaim langsung tanpa checkout.</p>
                @error('product_type') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field" data-type="software free">@include('shared.product-slug')</div>

            <div class="dk-field" id="price-section">
                <label for="price" class="dk-label">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $product ? (float) $product->price : '') }}" class="w-full dk-input">
                @error('price') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field" data-type="software">
                <label for="license_duration" class="dk-label">Masa Berlaku Lisensi</label>
                <select name="license_duration" id="license_duration" class="w-full dk-input">
                    @foreach(['1_month' => '1 Bulan', '6_months' => '6 Bulan', '1_year' => '1 Tahun', 'lifetime' => 'Lifetime'] as $key => $label)
                        <option value="{{ $key }}" @selected($duration === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('license_duration') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field" data-type="software">
                <label for="max_devices" class="dk-label">Jumlah PC per Lisensi</label>
                <input type="number" name="max_devices" id="max_devices" min="1" max="100" value="{{ old('max_devices', $product->max_devices ?? 1) }}" class="w-full dk-input">
                <p class="dk-hint">Berapa PC, laptop, atau HP yang boleh memakai satu kunci. Berlaku untuk semua kunci produk ini, termasuk yang sudah terjual.</p>
                @error('max_devices') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="dk-stack">
            <section class="dk-card dk-pad">
                <label for="thumbnail" class="dk-label">Thumbnail Produk <span class="dk-optional">(opsional)</span></label>
                @if($product?->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="Thumbnail saat ini" class="dk-thumb mb-3">
                @endif
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="w-full dk-input">
                <p class="dk-hint">{{ $product ? 'Maks 5MB. Kosongkan jika tidak ingin mengubah.' : 'Gambar persegi paling pas. Maks 5MB.' }}</p>
                @error('thumbnail') <p class="dk-err">{{ $message }}</p> @enderror
            </section>

            <section class="dk-card dk-pad">
                <div class="dk-field">
                    <label for="file" class="dk-label">File Produk</label>
                    <input type="file" name="file" id="file" class="w-full dk-input">
                    <p class="dk-hint" style="overflow-wrap: anywhere">
                        @if($product)
                            {{ $product->file_path ? 'File saat ini: ' . $product->file_path . '. Kosongkan jika tidak ingin mengubah.' : 'Belum ada file produk.' }}
                        @else
                            Maks 100MB. Isi salah satu: file di sini, atau link di bawah.
                        @endif
                    </p>
                    @error('file') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="file_url" class="dk-label">Link Eksternal (URL)</label>
                    <input type="url" name="file_url" id="file_url" value="{{ old('file_url', $product->file_url ?? '') }}" placeholder="https://drive.google.com/..." class="w-full dk-input">
                    <p class="dk-hint">Misal Google Drive atau Dropbox.</p>
                    @error('file_url') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </section>

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="dk-btn dk-btn-primary">{{ $product ? 'Update Produk' : 'Submit Produk' }}</button>
                <a href="{{ route('dashboard.member-products') }}" class="dk-btn dk-btn-outline">Batal</a>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    const type = document.getElementById('product_type'), price = document.getElementById('price');
    const sync = () => {
        const free = type.value === 'free';
        document.querySelectorAll('[data-type]').forEach(el => { el.hidden = !el.dataset.type.split(' ').includes(type.value); });
        document.getElementById('price-section').hidden = free;
        price.required = !free;
        if (free) price.value = '0';
    };
    type.addEventListener('change', sync);
    sync();
})();
</script>
