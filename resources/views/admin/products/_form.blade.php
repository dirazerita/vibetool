{{-- Formulir produk admin. $product: null saat menambah produk baru. --}}
@php
    $product ??= null;
    $type = old('product_type', $product->product_type ?? 'digital');
    $duration = old('license_duration', $product->license_duration ?? 'lifetime');
    $newThumbnail = old('thumbnail_path'); // gambar AI yang belum tersimpan saat formulir kembali karena ada isian yang salah
    $savedImage = $product?->thumbnail ? asset('storage/' . $product->thumbnail) : null;
    $shownImage = $newThumbnail ? asset('storage/' . $newThumbnail) : $savedImage;
    $aiLabel = $savedImage ? 'Buat ulang dengan AI' : 'Buat dengan AI';
    $packages = old('packages', $product ? $product->packages->map->only(['id', 'label', 'duration_type', 'price', 'compare_at_price', 'is_active'])->values()->all() : []);
    $rates = [
        'Komisi Affiliator' => ['Penjualan langsung dari user', [
            'commission_percent' => ['Sudah beli produk (%)', $product->commission_percent ?? 30],
            'commission_percent_non_owner' => ['Belum beli produk (%)', $product ? ($product->commission_percent_non_owner ?? $product->commission_percent) : 15],
        ]],
        'Bonus Upline' => ['Penjualan dari downline', [
            'upline_percent' => ['Sudah beli produk (%)', $product->upline_percent ?? 10],
            'upline_percent_non_owner' => ['Belum beli produk (%)', $product ? ($product->upline_percent_non_owner ?? $product->upline_percent) : 5],
        ]],
    ];
@endphp

@if($errors->any())
    <div class="dk-alert dk-alert-error" role="alert">
        <ul class="list-disc pl-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    @if($product) @method('PUT') @endif

    <div class="dk-split">
        <div class="dk-stack">
            <section class="dk-card dk-pad">
                <div class="dk-field">
                    <label for="title" class="dk-label">Judul Produk</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $product->title ?? '') }}" class="w-full dk-input" required>
                    @error('title') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="description" class="dk-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="w-full dk-input">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="product_type" class="dk-label">Tipe Produk</label>
                    <select name="product_type" id="product_type" class="w-full dk-input" required>
                        <option value="digital" @selected($type === 'digital')>Produk Digital (file/download)</option>
                        <option value="software" @selected($type === 'software')>Software / Tool (dengan lisensi)</option>
                        <option value="free" @selected($type === 'free')>Produk Gratis (Software via login akun)</option>
                    </select>
                    <p class="dk-hint" data-for="software">Setiap pembeli otomatis mendapat satu kunci. Software-nya harus memeriksa kunci itu, caranya ada di <a href="{{ route('admin.licenses.guide', array_filter(['produk' => $product?->slug])) }}" target="_blank" class="underline">panduan lisensi</a>.</p>
                    <p class="dk-hint" data-for="free">Harga otomatis 0 dan tombol "Beli Sekarang" berubah jadi "Dapatkan Gratis". Software divalidasi pakai email dan password akun VibeTool.Id member.</p>
                    @error('product_type') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">@include('shared.product-slug')</div>
            </section>

            <section class="dk-card dk-pad" data-for="paid">
                <h2 class="dk-tile-title mb-4">Harga</h2>
                <div class="dk-grid-2">
                    <div>
                        <label for="price" class="dk-label">Harga Jual (Rp)</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $product ? (float) $product->price : '') }}" class="w-full dk-input" data-paid>
                        <p class="dk-hint">Harga sebenarnya yang dibayar member.</p>
                        @error('price') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="compare_at_price" class="dk-label">Harga Coret (Rp) <span class="dk-optional">(opsional)</span></label>
                        <input type="number" name="compare_at_price" id="compare_at_price" value="{{ old('compare_at_price', $product?->compare_at_price ? (float) $product->compare_at_price : '') }}" class="w-full dk-input">
                        <p class="dk-hint">Tampil dicoret di atas harga jual. Tidak boleh lebih rendah dari harga jual.</p>
                        @error('compare_at_price') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            @include('admin.products._packages-section', ['existingPackages' => $packages])

            <section class="dk-card dk-pad" data-for="software">
                <h2 class="dk-tile-title mb-4">Lisensi</h2>
                <div class="dk-field" data-for="duration">
                    <label for="license_duration" class="dk-label">Masa Berlaku Lisensi</label>
                    <select name="license_duration" id="license_duration" class="w-full dk-input">
                        @foreach(['1_month' => '1 Bulan', '6_months' => '6 Bulan', '1_year' => '1 Tahun', 'lifetime' => 'Lifetime'] as $key => $label)
                            <option value="{{ $key }}" @selected($duration === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="dk-hint">Dihitung sejak order ditandai lunas.</p>
                    @error('license_duration') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="max_devices" class="dk-label">Jumlah PC per Lisensi</label>
                    <input type="number" name="max_devices" id="max_devices" min="1" max="100" value="{{ old('max_devices', $product->max_devices ?? 1) }}" class="w-full dk-input">
                    <p class="dk-hint">Berapa PC, laptop, atau HP yang boleh memakai satu kunci. Berlaku untuk semua kunci produk ini, termasuk yang sudah terjual.</p>
                    @error('max_devices') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="dk-card dk-pad" data-for="paid">
                <h2 class="dk-tile-title">Komisi</h2>
                <p class="dk-hint">Member yang sudah membeli produk ini biasanya dapat tarif lebih tinggi. Yang belum membeli tetap dapat komisi, tapi lebih kecil.</p>
                @foreach($rates as $heading => [$note, $fields])
                    <h3 class="dk-sub mt-6">{{ $heading }}</h3>
                    <p class="dk-hint mt-0 mb-3">{{ $note }}</p>
                    <div class="dk-grid-2">
                        @foreach($fields as $field => [$label, $value])
                            <div>
                                <label for="{{ $field }}" class="dk-label">{{ $label }}</label>
                                <input type="number" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, (float) $value) }}" step="0.01" class="w-full dk-input" data-paid>
                                @error($field) <p class="dk-err">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                    </div>
                @endforeach
                <h3 class="dk-sub mt-6">Bagian Pembuat Produk</h3>
                <p class="dk-hint mt-0 mb-3">
                    @if($product && ! $product->created_by)
                        Produk ini di-upload oleh admin, bukan member, jadi kolom ini tidak dipakai. Biarkan 0.
                    @elseif($product?->creator)
                        Dibayar ke {{ $product->creator->name }} setiap kali produk terjual, sebagai tambahan komisi affiliate/upline. Isi 0 untuk melewati.
                    @else
                        Hanya untuk produk yang di-upload member. Dibayar ke pembuat setiap kali produk terjual, sebagai tambahan komisi affiliate/upline. Isi 0 untuk melewati.
                    @endif
                </p>
                <label for="creator_share_percent" class="dk-label">Persentase untuk pembuat produk (%)</label>
                <input type="number" name="creator_share_percent" id="creator_share_percent" value="{{ old('creator_share_percent', (float) ($product->creator_share_percent ?? 0)) }}" step="0.01" min="0" max="100" class="w-full dk-input">
                @error('creator_share_percent') <p class="dk-err">{{ $message }}</p> @enderror
            </section>

            <section class="dk-card dk-pad" data-for="software">
                <div class="dk-row-between">
                    <h2 class="dk-tile-title">Webhook <span class="dk-optional">(opsional)</span></h2>
                    @if($product?->webhook_url)<a href="{{ route('admin.products.webhook-deliveries', $product) }}" class="dk-link">Riwayat pengiriman<x-icon name="arrow"/></a>@endif
                </div>
                <p class="dk-hint mb-5">Memberi tahu software Anda saat lisensi terbit (issued), dicabut (revoked), atau diperpanjang (renewed). Format datanya ada di <a href="{{ route('docs.license') }}#37-webhook" target="_blank" class="underline">dokumen teknis</a>.</p>
                <div class="dk-field">
                    <label for="webhook_url" class="dk-label">Webhook URL</label>
                    <input type="url" name="webhook_url" id="webhook_url" value="{{ old('webhook_url', $product->webhook_url ?? '') }}" placeholder="https://software-anda.com/api/vibetool-webhook" class="w-full dk-input">
                    @error('webhook_url') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="webhook_secret" class="dk-label">Webhook Secret</label>
                    <input type="text" name="webhook_secret" id="webhook_secret" value="{{ old('webhook_secret', $product->webhook_secret ?? '') }}" maxlength="128" placeholder="Teks acak, minimal 32 karakter" class="w-full dk-input" autocomplete="off">
                    <p class="dk-hint">Dipakai menandatangani tiap kiriman: HMAC-SHA256(body, secret) di header <code>X-Vibetool-Signature</code>. Tanpa secret, penerima tidak bisa memastikan pengirimnya.</p>
                    @error('webhook_secret') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>

        <div class="dk-stack dk-side" x-data="thumbnailAi()">
            <div class="dk-save"><section class="dk-card dk-pad">
                @if($product)
                    <label class="dk-check mb-5">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="dk-checkbox">
                        <span>Produk Aktif<span class="dk-hint block mt-1 font-normal">Produk nonaktif tidak tampil di katalog.</span></span>
                    </label>
                @endif
                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="dk-btn dk-btn-primary flex-1" :disabled="!!busy">{{ $product ? 'Update Produk' : 'Simpan Produk' }}</button>
                    <a href="{{ route('admin.products.index') }}" class="dk-btn dk-btn-outline">Batal</a>
                </div>
            </section></div>
            <section class="dk-card dk-pad">
                <p class="dk-label">Thumbnail Produk <span class="dk-optional">(opsional)</span></p>
                <img @if($shownImage) src="{{ $shownImage }}" @else x-cloak @endif x-show="src" :src="src" alt="Thumbnail produk" class="dk-thumb mb-3">
                <input type="hidden" name="thumbnail_path" :value="path">
                <div role="status">
                    <p x-show="busy" x-cloak class="dk-alert dk-alert-info" x-text="busy || ''"></p>
                    <p x-show="error" x-cloak class="dk-alert dk-alert-error" x-text="error"></p>
                    <div x-show="src !== saved && !busy" x-cloak class="dk-alert dk-alert-warning">
                        Gambar ini belum tersimpan. Klik {{ $product ? 'Update Produk' : 'Simpan Produk' }} untuk memakainya.
                        <button type="button" class="underline" @click="use(saved)">{{ $savedImage ? 'Kembali ke gambar lama' : 'Batalkan' }}</button>
                    </div>
                </div>
                <div class="dk-inset p-4 mb-5">
                    <label for="thumbnail-note" class="dk-label">Arahan untuk AI <span class="dk-optional">(opsional)</span></label>
                    <input type="text" id="thumbnail-note" x-model="note" @keydown.enter.prevent="make()" maxlength="500" placeholder="Misal: latar putih, ada mikrofon" class="w-full dk-input">
                    <button type="button" @click="make()" :disabled="!!busy" class="dk-btn dk-btn-outline w-full mt-3"><x-icon name="bulb"/><span x-text="busy ? 'Sedang membuat…' : '{{ $aiLabel }}'">{{ $aiLabel }}</span></button>
                    <p class="dk-hint mt-3">Dibuat dari judul dan deskripsi di formulir ini. Memakai saldo FAL.AI.</p>
                </div>
                <label for="thumbnail" class="dk-label">Atau unggah gambar sendiri</label>
                <input type="file" name="thumbnail" id="thumbnail" x-ref="file" @change="pick($event.target.files[0])" :disabled="!!busy" accept="image/*" class="w-full dk-input">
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
                    <p class="dk-hint">Misal Google Drive atau Dropbox. Jika diisi, tombol download member membuka link ini.</p>
                    @error('file_url') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>
    </div>
</form>

<script>
function thumbnailAi() {
    return {
        saved: @js($savedImage),
        src: @js($shownImage),
        path: @js($newThumbnail),
        note: '',
        busy: false,
        error: null,
        async make() {
            if (this.busy) return;
            const ask = async (url, body) => (await axios.post(url, body)).data, value = id => document.getElementById(id).value;
            this.error = null;
            this.busy = 'AI sedang menyusun ide gambarnya…';
            try {
                const { prompt } = await ask('{{ route('admin.ai-agent.thumbnail-prompt') }}', { title: value('title'), description: value('description'), note: this.note });
                this.busy = 'AI sedang menggambar. Ini bisa sampai 1 menit…';
                const image = await ask('{{ route('admin.ai-agent.thumbnail') }}', { prompt });
                this.use(image.thumbnail_url, image.thumbnail_path);
            } catch (e) {
                this.error = e.response?.data?.message || 'Gambar gagal dibuat (' + e.message + '). Coba lagi.';
            }
            this.busy = false;
        },
        // Gambar yang terlihat selalu sama dengan gambar yang akan disimpan.
        use(src, path = null) { this.src = src; this.path = path; this.$refs.file.value = ''; },
        pick(file) { this.path = null; this.src = file ? URL.createObjectURL(file) : this.saved; },
    };
}

(function () {
    const type = document.getElementById('product_type'), price = document.getElementById('price'), packages = document.getElementById('packages_enabled');
    const sync = () => {
        const free = type.value === 'free', software = type.value === 'software';
        const show = { free, software, paid: !free, duration: software && !packages.checked };
        document.querySelectorAll('[data-for]').forEach(el => { el.hidden = !show[el.dataset.for]; });
        document.querySelectorAll('[data-paid]').forEach(el => { el.required = !free; });
        if (free) price.value = '0';
    };
    type.addEventListener('change', sync);
    packages.addEventListener('change', sync);
    sync();
})();
</script>
