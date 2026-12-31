{{--
    Editor landing page, dipakai admin dan member. $product, $area (admin|dashboard).
    Konten utama, galeri, dan testimonial adalah formulir terpisah dengan tombol simpan sendiri.
--}}
@php
    $lp = $product->landingPage;
    $base = "$area.products.landing-page";
    $fonts = ['Sans-serif', 'Serif', 'Monospace', 'Poppins', 'Playfair Display', 'Roboto'];
    $sizes = ['32px', '40px', '48px', '56px', '64px'];
    $usesFullHtml = (bool) old('use_full_html', $lp->use_full_html ?? false);
    $testimonials = $product->landingPageTestimonials;
    $images = $product->landingPageImages;
@endphp
@include('shared.product-tabs', ['on' => 'landing'])

<form method="POST" action="{{ route("$base.update", $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="dk-split">
        <div class="dk-stack">
            <section class="dk-card dk-pad">
                <div class="dk-row-between mb-4">
                    <h2 class="dk-tile-title">Judul dan Gambar</h2>
                    @if($area === 'admin')
                        <button type="button" id="ai-fill-btn" onclick="aiFillContent()" class="dk-btn dk-btn-outline"><x-icon name="bulb"/><span>Isi dengan AI</span></button>
                    @endif
                </div>
                @if($area === 'admin')<p id="ai-fill-status" class="dk-alert dk-alert-info" role="status" hidden></p>@endif

                <div class="dk-field">
                    <label for="hero_title" class="dk-label">Judul Utama</label>
                    <input type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $lp->hero_title ?? $product->title) }}" class="w-full dk-input" required>
                    @error('hero_title') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="hero_subtitle" class="dk-label">Subjudul</label>
                    <input type="text" name="hero_subtitle" id="hero_subtitle" value="{{ old('hero_subtitle', $lp->hero_subtitle ?? '') }}" class="w-full dk-input">
                    @error('hero_subtitle') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field dk-styles">
                    @include('shared.landing-style-field', ['name' => 'hero_title_font', 'label' => 'Font Judul', 'default' => 'Poppins', 'options' => $fonts])
                    @include('shared.landing-style-field', ['name' => 'hero_title_size', 'label' => 'Ukuran Judul', 'default' => '48px', 'options' => $sizes])
                    @include('shared.landing-style-field', ['name' => 'hero_title_color', 'label' => 'Warna Judul', 'default' => '#ffffff', 'options' => null])
                </div>
                <div class="dk-field dk-styles">
                    @include('shared.landing-style-field', ['name' => 'hero_subtitle_font', 'label' => 'Font Subjudul', 'default' => 'Poppins', 'options' => $fonts])
                    @include('shared.landing-style-field', ['name' => 'hero_subtitle_color', 'label' => 'Warna Subjudul', 'default' => '#e2e8f0', 'options' => null])
                </div>
                <div class="dk-field">
                    <label for="hero_image" class="dk-label">Gambar Hero <span class="dk-optional">(opsional)</span></label>
                    @if($lp?->hero_image)
                        <img src="{{ asset('storage/' . $lp->hero_image) }}" alt="Gambar hero saat ini" class="dk-wide-img mb-3">
                    @endif
                    <input type="file" name="hero_image" id="hero_image" accept="image/*" class="w-full dk-input">
                    <p class="dk-hint">Maks 5MB, paling pas gambar mendatar (1200 x 630). Gambar baru otomatis mengganti yang lama.</p>
                    @if($lp?->hero_image)
                        <label class="dk-check mt-3"><input class="dk-checkbox" type="checkbox" name="remove_hero_image" value="1">Hapus gambar hero</label>
                    @endif
                    @error('hero_image') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="dk-card dk-pad">
                <label for="video_url" class="dk-label">URL Video (YouTube/Vimeo) <span class="dk-optional">(opsional)</span></label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url', $lp->video_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full dk-input">
                @error('video_url') <p class="dk-err">{{ $message }}</p> @enderror
                @if($lp?->video_url)
                    <iframe src="{{ \App\Helpers\VideoHelper::getEmbedUrl($lp->video_url) }}" title="Preview video" class="dk-video mt-4" style="max-width: 560px" loading="lazy" allowfullscreen></iframe>
                @endif
            </section>

            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">Tentang Produk</h2>
                <div class="dk-field">
                    <label for="about_content" class="dk-label">Konten tentang produk</label>
                    <textarea name="about_content" id="about_content" rows="15" class="w-full dk-input">{{ old('about_content', $lp->about_content ?? '') }}</textarea>
                    <p class="dk-hint">Bisa tempel dari Word, Google Docs, atau ChatGPT. Tanda mentah seperti # dan ### tampil sebagai teks biasa, jadi format ulang lewat toolbar.</p>
                    @error('about_content') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field dk-styles">
                    @include('shared.landing-style-field', ['name' => 'about_font', 'label' => 'Font Deskripsi', 'default' => 'Poppins', 'options' => $fonts])
                    @include('shared.landing-style-field', ['name' => 'about_color', 'label' => 'Warna Font', 'default' => '#374151', 'options' => null])
                    @include('shared.landing-style-field', ['name' => 'about_bg_color', 'label' => 'Warna Background', 'default' => '#ffffff', 'options' => null])
                </div>
            </section>

            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">HTML Sendiri</h2>
                <div class="dk-field">
                    <label for="custom_html" class="dk-label">Custom HTML <span class="dk-optional">(opsional)</span></label>
                    <p class="dk-hint">Tambahan section, tampil setelah bagian Tentang Produk.</p>
                    <textarea name="custom_html" id="custom_html" rows="10" class="w-full dk-input dk-codebox" spellcheck="false" placeholder="&lt;section style=&quot;padding: 80px 0; background: #f0f9ff;&quot;&gt;&#10;  &lt;h2&gt;Judul Section&lt;/h2&gt;&#10;  &lt;p&gt;Konten HTML Anda...&lt;/p&gt;&#10;&lt;/section&gt;">{{ old('custom_html', $lp->custom_html ?? '') }}</textarea>
                </div>
                <div class="dk-field">
                    <label class="dk-check">
                        <input class="dk-checkbox" type="checkbox" name="use_full_html" id="use_full_html" value="1" @checked($usesFullHtml) onchange="document.getElementById('full_html_block').hidden = !this.checked">
                        <span>Pakai Full HTML
                            <span class="dk-hint block mt-1 font-normal">Seluruh landing page diganti dengan satu halaman HTML buatan Anda, bukan sekadar section tambahan.</span>
                        </span>
                    </label>
                    <div id="full_html_block" class="mt-4" @if(! $usesFullHtml) hidden @endif>
                        <label for="full_html" class="dk-label">Kode HTML halaman utuh</label>
                        <textarea name="full_html" id="full_html" rows="18" class="w-full dk-input dk-codebox" style="white-space: pre; overflow-x: auto" spellcheck="false" placeholder="&lt;!DOCTYPE html&gt;&#10;&lt;html&gt;&#10;&lt;head&gt;&lt;meta charset=&quot;UTF-8&quot;&gt;&lt;title&gt;Judul&lt;/title&gt;&lt;/head&gt;&#10;&lt;body&gt;&#10;  &lt;h1&gt;Hello World&lt;/h1&gt;&#10;&lt;/body&gt;&#10;&lt;/html&gt;">{{ old('full_html', $lp->full_html ?? '') }}</textarea>
                        <p class="dk-hint">
                            @if($area === 'admin')Script, link, meta, dan title dari CDN dipertahankan. @endif
                            &lt;script&gt; inline dan event handler (onclick, dll) dihapus untuk keamanan. Landing page harus di-publish agar tampil.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <div class="dk-stack dk-sticky">
            <section class="dk-card dk-pad">
                <label class="dk-check">
                    <input class="dk-checkbox" type="checkbox" name="is_published" id="is_published" value="1" @checked(old('is_published', $lp->is_published ?? false))>
                    <span>Publish Landing Page
                        <span class="dk-hint block mt-1 font-normal">Jika tidak dipublish, halaman produk default akan ditampilkan.</span>
                    </span>
                </label>
                <button type="submit" class="dk-btn dk-btn-primary w-full mt-5">Simpan Konten Utama</button>
                <p class="dk-hint">Galeri dan testimonial di bawah punya tombol simpan sendiri.</p>
            </section>
            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">Warna Testimonial</h2>
                <div class="dk-styles">
                    @include('shared.landing-style-field', ['name' => 'testimonial_title_color', 'label' => 'Judul', 'default' => '#111827', 'options' => null])
                    @include('shared.landing-style-field', ['name' => 'testimonial_bg_color', 'label' => 'Background', 'default' => '#f9fafb', 'options' => null])
                </div>
            </section>
        </div>
    </div>
</form>

<div class="dk-split" style="margin-top: var(--vt-gap)">
    <section class="dk-card dk-pad">
        <h2 class="dk-tile-title mb-4">Testimonial</h2>
        @if($testimonials->isEmpty())<p class="dk-hint mb-4">Belum ada testimonial.</p>@endif
        <div class="dk-stack mb-6">
            @foreach($testimonials as $testimonial)
                <article class="dk-inset p-4">
                    <div class="dk-row-between">
                        <div class="dk-person">
                            @if($testimonial->avatar)
                                <img src="{{ asset('storage/' . $testimonial->avatar) }}" alt="" class="dk-initial">
                            @else
                                <span class="dk-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($testimonial->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <strong>{{ $testimonial->name }}</strong>
                                <span class="vt-stars" role="img" aria-label="{{ $testimonial->rating }} dari 5 bintang">
                                    @for($i = 1; $i <= 5; $i++)<svg class="{{ $i <= $testimonial->rating ? 'on' : '' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                                </span>
                            </div>
                        </div>
                        <span class="dk-badge {{ $testimonial->is_active ? 'dk-badge--green' : 'dk-badge--red' }}">{{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <p class="mt-3" style="font-size: 15px">{{ $testimonial->content }}</p>

                    <details class="dk-fold mt-3">
                        <summary class="dk-act dk-act--white">Edit</summary>
                        <form method="POST" action="{{ route("$base.testimonials.update", [$product, $testimonial]) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="dk-grid-2">
                                <div>
                                    <label for="testi_name-{{ $testimonial->id }}" class="dk-label">Nama</label>
                                    <input type="text" name="name" id="testi_name-{{ $testimonial->id }}" value="{{ $testimonial->name }}" class="w-full dk-input" required>
                                </div>
                                <div>
                                    <label for="testi_rating-{{ $testimonial->id }}" class="dk-label">Rating</label>
                                    <select name="rating" id="testi_rating-{{ $testimonial->id }}" class="w-full dk-input">
                                        @for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected($testimonial->rating == $i)>{{ $i }} Bintang</option>@endfor
                                    </select>
                                </div>
                            </div>
                            <div class="dk-field mt-5">
                                <label for="testi_content-{{ $testimonial->id }}" class="dk-label">Isi Testimonial</label>
                                <textarea name="content" id="testi_content-{{ $testimonial->id }}" rows="3" class="w-full dk-input" required>{{ $testimonial->content }}</textarea>
                            </div>
                            <div class="dk-field">
                                <label for="testi_avatar-{{ $testimonial->id }}" class="dk-label">Foto <span class="dk-optional">(opsional)</span></label>
                                <input type="file" name="avatar" id="testi_avatar-{{ $testimonial->id }}" accept="image/*" class="w-full dk-input">
                            </div>
                            <label class="dk-check mt-5"><input class="dk-checkbox" type="checkbox" name="is_active" value="1" @checked($testimonial->is_active)>Tampilkan di landing page</label>
                            <button type="submit" class="dk-btn dk-btn-primary mt-5">Simpan Testimonial</button>
                        </form>
                    </details>
                    <div class="flex gap-2 mt-2">
                        <form method="POST" action="{{ route("$base.testimonials.toggle", [$product, $testimonial]) }}">
                            @csrf
                            <button type="submit" class="dk-act dk-act--white">{{ $testimonial->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route("$base.testimonials.delete", [$product, $testimonial]) }}" onsubmit="return confirm('Hapus testimonial ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--white dk-act--red">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <h3 class="dk-sub mb-4">Tambah Testimonial Baru</h3>
        <form method="POST" action="{{ route("$base.testimonials.store", $product) }}" enctype="multipart/form-data">
            @csrf
            <div class="dk-grid-2">
                <div>
                    <label for="testi_name" class="dk-label">Nama</label>
                    <input type="text" name="name" id="testi_name" class="w-full dk-input" required>
                    @error('name') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="testi_rating" class="dk-label">Rating</label>
                    <select name="rating" id="testi_rating" class="w-full dk-input">
                        @for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} Bintang</option>@endfor
                    </select>
                    @error('rating') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="dk-field mt-5">
                <label for="testi_content" class="dk-label">Isi Testimonial</label>
                <textarea name="content" id="testi_content" rows="3" class="w-full dk-input" required></textarea>
                @error('content') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <div class="dk-field">
                <label for="testi_avatar" class="dk-label">Foto <span class="dk-optional">(opsional)</span></label>
                <input type="file" name="avatar" id="testi_avatar" accept="image/*" class="w-full dk-input">
                @error('avatar') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="dk-btn dk-btn-primary mt-5">Tambah Testimonial</button>
        </form>
    </section>

    <section class="dk-card dk-pad">
        <h2 class="dk-tile-title mb-4">Galeri Gambar</h2>
        @if($images->isEmpty())
            <p class="dk-hint mb-4">Belum ada gambar di galeri.</p>
        @else
            <div class="dk-media mb-6">
                @foreach($images as $image)
                    <figure>
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->caption ?: 'Gambar galeri ' . $loop->iteration }}" loading="lazy">
                        <figcaption>
                            <span>{{ $image->caption ?: 'Gambar ' . $loop->iteration }}</span>
                            <form method="POST" action="{{ route("$base.images.delete", [$product, $image]) }}" onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="dk-act dk-act--red">Hapus</button>
                            </form>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route("$base.images.upload", $product) }}" enctype="multipart/form-data">
            @csrf
            <label for="images" class="dk-label">Upload Gambar Baru</label>
            <input type="file" name="images[]" id="images" multiple accept="image/*" class="w-full dk-input" required>
            <p class="dk-hint">Pilih satu atau beberapa gambar. Maks 5MB per gambar.</p>
            @error('images') <p class="dk-err">{{ $message }}</p> @enderror
            @error('images.*') <p class="dk-err">{{ $message }}</p> @enderror
            <button type="submit" class="dk-btn dk-btn-primary mt-5"><x-icon name="upload"/>Upload Gambar</button>
        </form>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/tinymce@7.3.0/tinymce.min.js" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof tinymce === 'undefined') return;
    tinymce.init({
        selector: '#about_content',
        license_key: 'gpl',
        promotion: false,
        branding: false,
        menubar: false,
        height: 520,
        skin: 'oxide',
        content_css: 'default',
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
        toolbar: 'undo redo | blocks fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | blockquote hr | removeformat code fullscreen',
        block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Preformatted=pre; Blockquote=blockquote',
        font_size_formats: '12px 14px 16px 18px 20px 24px 28px 32px 36px 48px',
        paste_data_images: true,
        paste_as_text: false,
        extended_valid_elements: 'a[href|target|rel|title]',
        link_default_target: '_blank',
        link_assume_external_targets: 'https',
        content_style: 'body { font-family: Poppins, sans-serif; font-size: 15px; line-height: 1.6; padding: 12px; }',
        relative_urls: false,
        convert_urls: false,
        // Warna di editor mengikuti pilihan Warna Font dan Warna Background, supaya sama dengan hasilnya.
        setup(editor) {
            const inputs = ['about_color', 'about_bg_color'].map(id => document.getElementById(id));
            const paint = () => {
                editor.getBody().style.color = inputs[0].value;
                editor.getBody().style.backgroundColor = inputs[1].value;
            };
            editor.on('init', () => { paint(); inputs.forEach(input => input.addEventListener('input', paint)); });
        },
    });
});
</script>
@if($area === 'admin')
<script>
async function aiFillContent() {
    const btn = document.getElementById('ai-fill-btn'), label = btn.querySelector('span'), status = document.getElementById('ai-fill-status');
    const show = (msg, tone) => {
        status.hidden = false;
        status.className = 'dk-alert dk-alert-' + tone;
        status.textContent = msg;
    };
    btn.disabled = true;
    label.textContent = 'AI sedang menulis…';
    show('AI sedang menyusun judul, subjudul, dan konten produk, sekitar 30-60 detik…', 'info');
    try {
        const res = await fetch('{{ route('admin.ai-agent.landing-content', $product) }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) throw new Error(data.message || ('Gagal (HTTP ' + res.status + ')'));
        document.getElementById('hero_title').value = data.hero_title;
        document.getElementById('hero_subtitle').value = data.hero_subtitle;
        const editor = (typeof tinymce !== 'undefined') ? tinymce.get('about_content') : null;
        if (editor) {
            editor.setContent(data.about_html);
        } else {
            document.getElementById('about_content').value = data.about_html;
        }
        show('Selesai. Judul, subjudul, dan konten sudah terisi. Rapikan lalu klik Simpan Konten Utama.', 'success');
    } catch (e) {
        show(e.message, 'error');
    } finally {
        btn.disabled = false;
        label.textContent = 'Isi dengan AI';
    }
}
</script>
@endif
