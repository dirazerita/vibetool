{{-- Slug di formulir produk, mengikuti judul yang sedang diketik. $product: null saat menambah produk baru. --}}
<p class="dk-label">Slug Produk</p>
<div class="dk-copy">
    <code class="dk-key" id="product-slug">{{ $product?->slug }}</code>
    <button type="button" class="dk-btn dk-btn-outline" data-copy-from="product-slug"><x-icon name="copy"/><span>Salin</span></button>
</div>
<p class="dk-hint">Kode yang ditulis di software untuk mengenali produk ini. Dibuat dari judul.</p>
<p class="dk-err" id="slug-changed" hidden>Judulnya diganti, jadi slug ikut berubah. Software yang sudah beredar memakai slug lama dan akan menolak semua kunci.</p>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var saved = @js(['title' => $product?->title, 'slug' => $product?->slug]);
    var title = document.getElementById('title'), slug = document.getElementById('product-slug');
    var sync = function () {
        var value = title.value.trim() === saved.title ? saved.slug : slugFromTitle(title.value);
        slug.textContent = value || 'Isi judul produk dulu';
        slug.nextElementSibling.hidden = !value;
        document.getElementById('slug-changed').hidden = !saved.slug || value === saved.slug;
    };
    title.addEventListener('input', sync);
    sync();
});
</script>
