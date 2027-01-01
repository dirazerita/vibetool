{{--
    Panduan memberi lisensi ke produk.
    $admin    : true untuk admin, false untuk member yang menjual produk.
    $products : produk software milik pembaca, daftar [title, slug].
    $selected : produk yang dipilih lebih dulu, atau null kalau belum ada.
--}}
<div class="dk-head">
    <div>
        <a href="{{ $admin ? route('admin.licenses') : route('dashboard.member-products') }}" class="dk-back"><x-icon name="back"/>{{ $admin ? 'Manajemen Lisensi' : 'Produk Saya' }}</a>
        <h1>Cara memberi lisensi ke produk</h1>
        <p>VibeTool membuat satu kunci untuk setiap pembeli. Anda memilih tipe produknya, lalu membuat software memeriksa kunci itu.</p>
    </div>
</div>

<ol class="vt-aurora dk-flow" aria-label="Yang terjadi setelah produk terjual">
    <li><span class="vt-ico"><x-icon name="card"/></span><div><strong>Pesanan lunas</strong><p>{{ $admin ? 'Setelah Anda klik Tandai Lunas, atau otomatis kalau pembayarannya online.' : 'Setelah pembayaran pembeli dikonfirmasi.' }}</p></div></li>
    <li><span class="vt-ico"><x-icon name="key"/></span><div><strong>Kunci dibuat</strong><p>VibeTool membuatnya otomatis, satu untuk tiap pesanan.</p></div></li>
    <li><span class="vt-ico"><x-icon name="copy"/></span><div><strong>Pembeli menyalin kunci</strong><p>Dari menu Lisensi Saya. Kunci tidak dikirim lewat email.</p></div></li>
    <li><span class="vt-ico"><x-icon name="check"/></span><div><strong>Software terbuka</strong><p>Setelah software memeriksa kunci itu ke VibeTool.</p></div></li>
</ol>

<div class="dk-split">
    <div class="dk-stack">
        <section class="dk-card dk-pad dk-step">
            <span class="dk-initial">1</span>
            <h2 class="dk-tile-title">Pilih tipe produk berlisensi</h2>
            <div>
                <ul class="dk-howto">
                    @if($admin)
                        <li>Buka <a href="{{ route('admin.products.index') }}">Produk</a>, lalu klik <b>Tambah Produk</b> atau <b>Edit</b>. Untuk produk baru, kerjakan langkah 2 dulu supaya software yang diunggah sudah memeriksa kunci.</li>
                        <li>Di <b>Tipe Produk</b>, pilih <b>Software / Tool (dengan lisensi)</b>.</li>
                        <li>Tentukan <b>Masa Berlaku Lisensi</b>. Kalau harganya berbeda untuk tiap durasi, centang <b>Paket harga per durasi lisensi</b>.</li>
                        <li>Isi <b>Jumlah PC per Lisensi</b>: berapa PC, laptop, atau HP yang boleh memakai satu kunci. Bisa juga diubah di <a href="{{ route('admin.licenses') }}">Lisensi</a>, tombol <b>Kelola</b>.</li>
                    @else
                        <li>Buka <a href="{{ route('dashboard.member-products') }}">Produk Saya</a>, lalu klik <b>Upload Produk Baru</b> atau <b>Edit</b>. Untuk produk baru, kerjakan langkah 2 dulu supaya software yang diunggah sudah memeriksa kunci.</li>
                        <li>Di <b>Tipe Produk</b>, pilih <b>Software / Tool (dengan lisensi)</b>.</li>
                        <li>Tentukan <b>Masa Berlaku Lisensi</b>.</li>
                        <li>Isi <b>Jumlah PC per Lisensi</b>: berapa PC, laptop, atau HP yang boleh memakai satu kunci.</li>
                    @endif
                </ul>
                <p class="dk-hint">Produk Gratis tidak memakai kunci. Software-nya memeriksa email dan password akun VibeTool, caranya ada di <a href="{{ route('docs.license') }}#4-mode-b-software-gratis" target="_blank" class="underline">dokumen teknis bagian 4</a>.</p>
            </div>
        </section>

        <section class="dk-card dk-pad dk-step" x-data="licensePrompt()">
            <span class="dk-initial">2</span>
            <h2 class="dk-tile-title">Buat software memeriksa kunci</h2>
            <div>
                <p class="dk-text">Tanpa langkah ini, siapa saja bisa memakai software tanpa kunci. Kalau software Anda dibuat dengan AI, tempel instruksi di bawah ke AI tersebut.</p>
                @if($products->isNotEmpty())
                    <div class="mt-5">
                        <label for="guide-product" class="dk-label">Produk</label>
                        <select id="guide-product" class="w-full dk-input" x-model="pick">
                            @foreach($products as $product)
                                <option value="{{ $product['slug'] }}" @selected($product === $selected)>{{ $product['title'] }}</option>
                            @endforeach
                            <option value="">Produk yang belum diunggah</option>
                        </select>
                    </div>
                @endif
                <div class="mt-5" x-show="!pick" @if($selected) x-cloak @endif>
                    <label for="guide-title" class="dk-label">Judul produk</label>
                    <input type="text" id="guide-title" class="w-full dk-input" x-model="title" placeholder="Judul yang akan dipakai">
                    <p class="dk-hint">Unggah produknya nanti dengan judul yang sama persis, karena slug dibuat dari judul.</p>
                </div>
                <div class="mt-5">
                    <p class="dk-label">Slug Produk</p>
                    <div class="dk-copy">
                        <code class="dk-key" id="guide-slug" x-text="slug">{{ $selected['slug'] ?? 'slug-produk-anda' }}</code>
                        <button type="button" class="dk-btn dk-btn-outline" data-copy-from="guide-slug"><x-icon name="copy"/><span>Salin</span></button>
                    </div>
                    <p class="dk-hint">Kode yang ditulis di software untuk mengenali produk ini. Sudah tertulis di instruksi di bawah.</p>
                </div>
                <div class="dk-row-between mt-5 mb-2">
                    <p class="dk-label">Instruksi untuk AI</p>
                    <button type="button" class="dk-btn dk-btn-primary" data-copy-from="license-prompt"><x-icon name="copy"/><span>Salin instruksi</span></button>
                </div>
                <div class="dk-copytext" id="license-prompt" tabindex="0" role="region" aria-label="Instruksi untuk AI">@include('shared.license-prompt', ['name' => $selected['title'] ?? 'Judul produk Anda', 'slug' => $selected['slug'] ?? 'slug-produk-anda'])</div>
                <p class="dk-hint">Mengerjakannya sendiri? Aturannya sama. Contoh kode Node.js, Python, dan PHP ada di <a href="{{ route('docs.license') }}" target="_blank" class="underline">dokumen teknis</a>.</p>
            </div>
        </section>

        <section class="dk-card dk-pad dk-step">
            <span class="dk-initial">3</span>
            <h2 class="dk-tile-title">Uji sebelum dijual</h2>
            <div>
                @if($admin)
                    <p class="dk-text">Buka <a href="{{ route('admin.licenses') }}" class="underline">Lisensi</a>, lalu klik <b>Kelola</b>. Kalau sudah ada kunci atas nama Anda, pakai kunci itu. Kalau belum ada, beli produknya dengan akun member lain milik Anda, lalu klik <b>Tandai Lunas</b> di <a href="{{ route('admin.orders') }}" class="underline">Pesanan</a>. Masukkan kuncinya ke software dan pastikan:</p>
                @else
                    <p class="dk-text">Begitu produk disetujui admin, kunci untuk Anda sendiri muncul di <a href="{{ route('dashboard.licenses') }}" class="underline">Lisensi Saya</a>. Masukkan ke software dan pastikan:</p>
                @endif
                <ul class="dk-howto">
                    <li>Kunci yang benar membuka software.</li>
                    <li>Kunci asal, misalnya <code>COBA-0000-0000-0000</code>, ditolak.</li>
                    <li>Setelah ditutup dan dibuka lagi, software tidak menanyakan kunci.</li>
                    <li>Di PC yang melebihi batas, kunci yang sama ditolak.</li>
                </ul>
                @if($admin)
                    <p class="dk-hint">Kunci atas nama Anda dibuat otomatis untuk produk dari AI Agent. Kalau menguji dengan pembelian, buka akun pembelinya di <a href="{{ route('admin.members') }}" class="underline">Member</a> dan klik <b>Batalkan Lunas</b>. Kunci ujinya terhapus dan pesanan tidak terhitung sebagai penjualan.</p>
                @else
                    <p class="dk-hint">Kuncinya belum ada padahal produk sudah disetujui? Buka <b>Edit</b> di produk itu, lalu klik <b>Update Produk</b>.</p>
                @endif
            </div>
        </section>

        <section class="dk-card dk-pad dk-step">
            <span class="dk-initial">4</span>
            <h2 class="dk-tile-title">Unggah versi barunya</h2>
            <div>
                <p class="dk-text">Buka <b>Edit</b> di produk itu, lalu ganti <b>File Produk</b> atau <b>Link Eksternal</b> dengan versi yang sudah memeriksa kunci. Kalau keduanya terisi, pembeli mendapat yang di Link Eksternal.</p>
                <p class="dk-hint">Versi lama yang sudah diunduh pembeli tetap bisa dibuka tanpa kunci.</p>
            </div>
        </section>
    </div>

    <div class="dk-stack dk-sticky">
        <section class="dk-card dk-pad">
            <h2 class="dk-tile-title">Setelah terjual</h2>
            <dl class="dk-notes">
                @if($admin)
                    <div><dt>Pembeli lama belum punya kunci</dt><dd>Terjadi kalau produknya terjual sebelum bertipe Software. Buka <a href="{{ route('admin.licenses') }}">Lisensi</a>, klik <b>Kelola</b>, lalu <b>Generate Lisensi</b>.</dd></div>
                    <div><dt>Pembeli ganti laptop</dt><dd>Pembeli bisa klik <b>Reset Perangkat</b> di Lisensi Saya. Anda juga bisa: klik <b>Kelola</b>, lalu angka di kolom Perangkat.</dd></div>
                    <div><dt>Masa berlaku diperpanjang</dt><dd>Klik <b>Kelola</b>, lalu <b>Masa berlaku</b>.</dd></div>
                    <div><dt>Uang pembeli dikembalikan</dt><dd>Buka pembelinya di Member, lalu klik <b>Batalkan Lunas</b>. Kunci dan komisinya terhapus.</dd></div>
                    <div><dt>Kunci tersebar ke orang lain</dt><dd>Klik <b>Kelola</b>, lalu <b>Hapus</b> kunci itu. Setelah itu klik <b>Generate Lisensi</b> supaya pembelinya mendapat kunci baru. Masa berlakunya dihitung dari awal.</dd></div>
                    <div><dt>Angka Tersedia 0</dt><dd>Itu normal. Kunci dibuat saat pesanan lunas, jadi Anda tidak perlu menambah stok.</dd></div>
                @else
                    <div><dt>Pembeli ganti laptop</dt><dd>Pembeli klik <b>Reset Perangkat</b> di Lisensi Saya, lalu mengaktifkan software di laptop barunya.</dd></div>
                    <div><dt>Perpanjangan, pengembalian uang, atau kunci tersebar</dt><dd>Admin yang mengubahnya. Kirim nama pembeli dan produknya lewat menu <a href="{{ route('dashboard.messages') }}">Pesan</a>.</dd></div>
                @endif
            </dl>
        </section>

        <section class="dk-alert dk-alert-warning">
            <h2 class="font-bold">Jangan dilakukan setelah software beredar</h2>
            <dl class="dk-notes">
                <div><dt>Mengganti judul produk</dt><dd>Slug dan alamat produknya ikut berubah, sehingga software yang sudah beredar menolak semua kunci.</dd></div>
                <div><dt>Menghapus produk</dt><dd>Kunci semua pembeli ikut terhapus. {{ $admin ? 'Nonaktifkan saja.' : 'Minta admin menonaktifkannya saja.' }}</dd></div>
            </dl>
        </section>
    </div>
</div>

<script>
function licensePrompt() {
    return {
        products: @js($products),
        pick: @js($selected['slug'] ?? ''),
        title: '',
        get name() { return this.pick ? this.products.find(p => p.slug === this.pick).title : (this.title.trim() || 'Judul produk Anda'); },
        get slug() { return this.pick || slugFromTitle(this.title) || 'slug-produk-anda'; },
    };
}
</script>
