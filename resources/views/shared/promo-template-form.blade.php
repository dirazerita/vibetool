{{--
    Formulir template promo untuk admin dan member.
    $template, $products
    $admin : true di panel admin (kategori bisa dipilih), false di dashboard member (selalu promo produk)

    Formulir hapus lampiran sengaja diletakkan di luar formulir utama. <form> di dalam <form> membuat
    tombol Simpan ikut mengirim perintah hapus untuk seluruh template.
--}}
@php
    $rules = \App\Http\Controllers\Admin\PromoTemplateController::class;
    $base = $admin ? 'admin.promo-templates' : 'dashboard.promo-templates';
    $site = rtrim(url('/'), '/');
    $person = [
        '{nama_member}' => 'Budi Susanto',
        '{kode_referral}' => 'BUDI123',
        '{link_referral}' => $site.'?ref=BUDI123',
    ];
    $setup = [
        'category' => $admin ? old('category', $template->category ?? 'member') : 'product',
        'body' => old('body', $template->body ?? ''),
        'lists' => [
            'member' => \App\Models\PromoTemplate::PLACEHOLDERS_MEMBER,
            'product' => \App\Models\PromoTemplate::PLACEHOLDERS_PRODUCT,
        ],
        'samples' => [
            'member' => $person,
            'product' => $person + [
                '{nama_produk}' => $admin ? 'VibeTool Studio Pro' : 'Produk Anda',
                '{harga}' => 'Rp 199.000',
                '{harga_coret}' => 'Rp 299.000',
                '{link_produk}' => $site.'/p/'.($admin ? 'vibetool-studio-pro' : 'produk-anda').'?ref=BUDI123',
                '{deskripsi}' => $admin ? 'Software desain video all-in-one untuk creator.' : 'Deskripsi singkat produk Anda akan tampil di sini.',
            ],
        ],
    ];
    $noProduct = ! $admin && $products->isEmpty();
@endphp

<form method="POST" action="{{ $template->exists ? route($base.'.update', $template) : route($base.'.store') }}" enctype="multipart/form-data" x-data="promoTemplateForm(@js($setup))">
    @csrf
    @if($template->exists) @method('PUT') @endif

    <div class="dk-split">
        <div class="dk-stack">
            <div class="dk-card dk-pad">
                <div class="dk-field">
                    <label class="dk-label" for="title">Judul Template</label>
                    <input type="text" id="title" name="title" class="dk-input w-full" value="{{ old('title', $template->title) }}" maxlength="200" required placeholder="{{ $admin ? 'Mis. Ajakan rekrut affiliate / Promo Telegram launching produk' : 'Mis. Promo launching produk saya' }}">
                    @error('title') <p class="dk-err">{{ $message }}</p> @enderror
                </div>

                @if($admin)
                    <div class="dk-field">
                        <label class="dk-label" for="category">Kategori</label>
                        <select id="category" name="category" class="dk-input w-full" x-model="category" required>
                            <option value="member" @selected($setup['category'] === 'member')>Promo Member, untuk rekrut affiliate baru</option>
                            <option value="product" @selected($setup['category'] === 'product')>Promo Produk, untuk promosikan produk tertentu</option>
                        </select>
                        @error('category') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="dk-field" @if($admin) x-show="category === 'product'" x-cloak @endif>
                    <label class="dk-label" for="product_id">{{ $admin ? 'Produk Terkait' : 'Produk' }}</label>
                    @if($noProduct)
                        <p class="dk-alert dk-alert-warning mb-0">Anda belum punya produk yang sudah disetujui admin. <a class="underline font-semibold" href="{{ route('dashboard.member-products.create') }}">Upload produk dulu</a></p>
                    @else
                        <select id="product_id" name="product_id" class="dk-input w-full" @required(! $admin)>
                            <option value="">{{ $admin ? 'Pilih produk' : 'Pilih produk Anda' }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id', $template->product_id) == $product->id)>{{ $product->title }}</option>
                            @endforeach
                        </select>
                        <p class="dk-hint">{{ $admin ? 'Placeholder produk seperti {nama_produk} akan diisi dari produk ini.' : 'Hanya produk yang Anda upload sendiri yang muncul di sini.' }}</p>
                    @endif
                    @error('product_id') <p class="dk-err">{{ $message }}</p> @enderror
                </div>

                <div class="dk-field">
                    <label class="dk-label" for="body">Isi Template</label>
                    <textarea id="body" name="body" x-model="body" x-ref="body" class="dk-input w-full" rows="9" maxlength="5000" required placeholder="Tulis isi template di sini...">{{ $setup['body'] }}</textarea>
                    @error('body') <p class="dk-err">{{ $message }}</p> @enderror
                    <p class="dk-hint mb-2">Klik placeholder untuk menyisipkannya. Isinya diganti otomatis dengan data member yang membagikan.</p>
                    <div class="dk-tags">
                        <template x-for="(desc, ph) in lists[category]" :key="ph">
                            <button type="button" class="dk-act" @click="insert(ph)" :title="desc" x-text="ph"></button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="dk-card dk-pad">
                <h2 class="dk-tile-title">Lampiran Gambar &amp; Video{{ $admin ? '' : ' (opsional)' }}</h2>
                <p class="dk-hint mb-4">Member bisa download dan share file ini bareng teks template. Maks {{ $rules::MAX_MEDIA_PER_TEMPLATE }} file per template.</p>

                @if($template->exists && $template->media->isNotEmpty())
                    <div class="dk-media mb-5">
                        @foreach($template->media as $media)
                            <figure>
                                @if($media->isImage())
                                    <a href="{{ $media->url() }}" target="_blank" rel="noopener"><img src="{{ $media->url() }}" alt="{{ $media->original_name }}" loading="lazy"></a>
                                @else
                                    <video src="{{ $media->url() }}" controls preload="metadata"></video>
                                @endif
                                <figcaption>
                                    <span title="{{ $media->original_name }}">{{ $media->humanSize() }}</span>
                                    <button type="submit" form="hapus-media-{{ $media->id }}" class="dk-act dk-act--red">Hapus</button>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endif

                <div class="dk-grid-2">
                    <div>
                        <label class="dk-label" for="images">Tambah Gambar</label>
                        <input type="file" id="images" name="images[]" class="dk-input w-full" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                        <p class="dk-hint">JPG, PNG, WebP, atau GIF, maks {{ (int) ($rules::MAX_IMAGE_KB / 1024) }} MB per file.</p>
                        @error('images') <p class="dk-err">{{ $message }}</p> @enderror
                        @error('images.*') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="dk-label" for="videos">Tambah Video</label>
                        <input type="file" id="videos" name="videos[]" class="dk-input w-full" accept="video/mp4,video/webm,video/quicktime" multiple>
                        <p class="dk-hint">MP4, WebM, atau MOV, maks {{ (int) ($rules::MAX_VIDEO_KB / 1024) }} MB per file.</p>
                        @error('videos') <p class="dk-err">{{ $message }}</p> @enderror
                        @error('videos.*') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="dk-stack">
            <div class="vt-grain dk-pad" style="border-radius: var(--vt-r-tile)">
                <h2 class="dk-tile-title mb-3">Preview</h2>
                <div class="dk-bubble" x-html="preview" style="min-height: 130px"></div>
            </div>

            <div class="dk-card dk-pad">
                <label class="dk-check">
                    <input class="dk-checkbox" type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active))>
                    {{ $admin ? 'Template aktif (muncul di halaman promo member)' : 'Template aktif' }}
                </label>
                @unless($admin)
                    <p class="dk-hint">Hanya template aktif dan disetujui admin yang muncul di halaman promo.</p>
                @endunless

                <div class="mt-5">
                    <label class="dk-label" for="order">Urutan</label>
                    <input type="number" id="order" name="order" class="dk-input w-full" value="{{ old('order', $template->order) }}" min="0" max="999">
                    <p class="dk-hint">Angka kecil tampil duluan. Default 0.</p>
                </div>

                <button type="submit" class="dk-btn dk-btn-primary w-full mt-5" @disabled($noProduct && ! $template->exists)>{{ $template->exists ? 'Simpan Perubahan' : ($admin ? 'Buat Template' : 'Kirim untuk Review Admin') }}</button>
            </div>
        </div>
    </div>
</form>

@if($template->exists)
    @foreach($template->media as $media)
        <form id="hapus-media-{{ $media->id }}" method="POST" action="{{ route($base.'.media.destroy', [$template, $media]) }}" onsubmit="return confirm('Hapus file ini?');">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif

<script>
function promoTemplateForm(setup) {
    return {
        ...setup,
        get preview() {
            let out = this.body || '';
            for (const [key, value] of Object.entries(this.samples[this.category])) out = out.split(key).join(value);
            const safe = out.replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
            return safe.replace(/(https?:\/\/[^\s]+)/g, '<span class="dk-blue">$1</span>');
        },
        insert(ph) {
            const box = this.$refs.body, at = box.selectionStart;
            this.body = this.body.slice(0, at) + ph + this.body.slice(box.selectionEnd);
            this.$nextTick(() => { box.focus(); box.setSelectionRange(at + ph.length, at + ph.length); });
        },
    };
}
</script>
