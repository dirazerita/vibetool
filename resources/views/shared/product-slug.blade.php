{{-- Isian slug di formulir produk. $product: null saat menambah produk baru, slug-nya mengikuti judul sampai diisi sendiri. --}}
<label for="slug" class="dk-label">Slug Produk</label>
<div class="flex items-center gap-2">
    <input type="text" name="slug" id="slug" value="{{ old('slug', $product?->slug) }}" data-saved="{{ $product?->slug }}" maxlength="255" placeholder="Otomatis dari judul" autocomplete="off" autocapitalize="none" spellcheck="false" class="flex-1 min-w-0 dk-input" style="scroll-margin-top: 110px">
    <button type="button" class="dk-btn dk-btn-outline" data-copy-from="slug"><x-icon name="copy"/><span>Salin</span></button>
</div>
<p class="dk-hint">Bagian akhir alamat halaman produk, sekaligus kode yang ditulis di software untuk mengenali produk ini.@if($product) Boleh diganti: link dan software yang memakai slug lama tetap berfungsi.@endif</p>
@error('slug') <p class="dk-err">{{ $message }}</p> @enderror

<script>
document.addEventListener('DOMContentLoaded', function () {
    var title = document.getElementById('title'), slug = document.getElementById('slug'), saved = slug.dataset.saved;
    var followsTitle = !saved && slug.value === slugFromTitle(title.value);
    title.addEventListener('input', function () { if (followsTitle) slug.value = slugFromTitle(title.value); });
    // Dirapikan setelah selesai diketik. Kalau dikosongkan, kembali ke slug tersimpan atau ke slug dari judul.
    slug.addEventListener('change', function () {
        slug.value = slugFromTitle(slug.value);
        followsTitle = !saved && !slug.value;
        slug.value = slug.value || saved || slugFromTitle(title.value);
    });
});
</script>
