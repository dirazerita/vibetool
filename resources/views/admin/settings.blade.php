@extends('layouts.admin')
@section('title', 'Pengaturan')

@section('content')
@php
    use App\Services\FalAiService;

    $on = fn ($field, $stored) => session()->hasOldInput() ? (bool) old($field) : (bool) $stored;
    $checkout = $manualPaymentEnabled ? 'manual' : ($pakasirEnabled ? 'pakasir' : 'xendit');
    $inUse = '<span class="dk-badge dk-badge--green">Dipakai saat checkout</span>';
@endphp
<div class="dk-head">
    <div>
        <h1>Pengaturan</h1>
        <p>Pembayaran, notifikasi, dan AI Agent.@if($checkout === 'xendit') Checkout saat ini memakai Xendit, karena pembayaran manual dan Pakasir sama-sama mati.@endif</p>
    </div>
</div>

@if($errors->any())
    <div class="dk-alert dk-alert-error" role="alert">
        <ul class="list-disc pl-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" x-data="{ manual: @js($on('manual_payment_enabled', $manualPaymentEnabled)), pakasir: @js($on('pakasir_enabled', $pakasirEnabled)), telegram: @js($on('telegram_enabled', $telegramEnabled)) }">
    @csrf @method('PUT')

    <div class="dk-twin">
        <div class="dk-stack">
            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">Aktivasi Member</h2>
                <label for="whatsapp_admin" class="dk-label">Nomor WhatsApp Admin</label>
                <input type="tel" name="whatsapp_admin" id="whatsapp_admin" value="{{ old('whatsapp_admin', $whatsappAdmin) }}" placeholder="contoh: 082312181216" class="w-full dk-input" required>
                <p class="dk-hint">Member baru menghubungi nomor ini untuk minta aktivasi akun. Boleh diawali 08, 62, atau +62.</p>
                @error('whatsapp_admin') <p class="dk-err">{{ $message }}</p> @enderror
            </section>

            <section class="dk-card dk-pad">
                <div class="dk-row-between mb-4">
                    <h2 class="dk-tile-title">Transfer Bank Manual</h2>
                    @if($checkout === 'manual'){!! $inUse !!}@endif
                </div>
                <label class="dk-check">
                    <input type="checkbox" name="manual_payment_enabled" value="1" x-model="manual" class="dk-checkbox">
                    <span>Aktifkan pembayaran manual<span class="dk-hint block mt-1 font-normal">Semua checkout memakai transfer bank. Member mengupload bukti, lalu admin menandai lunas dari menu Pesanan. Pakasir dan Xendit tidak dipakai.</span></span>
                </label>
                <div class="mt-6" x-show="manual" x-cloak>
                    @foreach([
                        'manual_bank_name' => ['Nama Bank', $manualBankName, 'contoh: BCA / Mandiri / BRI'],
                        'manual_bank_account' => ['Nomor Rekening', $manualBankAccount, 'contoh: 1234567890'],
                        'manual_bank_holder' => ['Atas Nama', $manualBankHolder, 'nama pemilik rekening'],
                    ] as $field => [$label, $value, $example])
                        <div class="dk-field">
                            <label for="{{ $field }}" class="dk-label">{{ $label }}</label>
                            <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $value) }}" placeholder="{{ $example }}" class="w-full dk-input" :required="manual">
                            @error($field) <p class="dk-err">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                    <div class="dk-field">
                        <label for="manual_payment_note" class="dk-label">Catatan Tambahan <span class="dk-optional">(opsional)</span></label>
                        <textarea name="manual_payment_note" id="manual_payment_note" rows="3" placeholder="contoh: Mohon transfer sesuai nominal yang tertera dan cantumkan ID pesanan di berita transfer." class="w-full dk-input">{{ old('manual_payment_note', $manualPaymentNote) }}</textarea>
                        @error('manual_payment_note') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="dk-card dk-pad">
                <div class="dk-row-between mb-4">
                    <h2 class="dk-tile-title">Pakasir</h2>
                    @if($checkout === 'pakasir'){!! $inUse !!}@endif
                </div>
                <label class="dk-check">
                    <input type="checkbox" name="pakasir_enabled" value="1" x-model="pakasir" class="dk-checkbox">
                    <span>Aktifkan Pakasir<span class="dk-hint block mt-1 font-normal">QRIS dan Virtual Account lewat pakasir.com. Menggantikan Xendit, tetapi tidak dipakai selama pembayaran manual aktif.</span></span>
                </label>
                <p class="dk-hint" x-show="manual && pakasir" x-cloak>Pembayaran manual masih aktif, jadi Pakasir belum dipakai.</p>
                <div class="mt-6" x-show="pakasir" x-cloak>
                    <div class="dk-field">
                        <label for="pakasir_slug" class="dk-label">Slug Proyek</label>
                        <input type="text" name="pakasir_slug" id="pakasir_slug" value="{{ old('pakasir_slug', $pakasirSlug) }}" placeholder="contoh: vibetool" class="w-full dk-input" :required="pakasir">
                        @error('pakasir_slug') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                    <div class="dk-field">
                        <label for="pakasir_api_key" class="dk-label">API Key</label>
                        <input type="text" name="pakasir_api_key" id="pakasir_api_key" value="{{ old('pakasir_api_key', $pakasirApiKey) }}" class="w-full dk-input" autocomplete="off" spellcheck="false" :required="pakasir">
                        <p class="dk-hint">Slug dan API Key ada di halaman detail proyek <a href="https://pakasir.com" target="_blank" rel="noopener" class="underline">pakasir.com</a>.</p>
                        @error('pakasir_api_key') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                    <div class="dk-field">
                        <p class="dk-label">Webhook URL</p>
                        <div class="dk-copy">
                            <code>{{ url('/webhook/pakasir') }}</code>
                            <button type="button" class="dk-btn dk-btn-outline" data-copy="{{ url('/webhook/pakasir') }}"><x-icon name="copy"/><span>Salin</span></button>
                        </div>
                        <p class="dk-hint">Tempel di dashboard Pakasir supaya pesanan otomatis lunas.</p>
                    </div>
                </div>
            </section>
        </div>

        <div class="dk-stack">
            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">Telegram</h2>
                <label class="dk-check">
                    <input type="checkbox" name="telegram_enabled" value="1" x-model="telegram" class="dk-checkbox">
                    <span>Aktifkan notifikasi Telegram<span class="dk-hint block mt-1 font-normal">Kabar member baru, pesanan manual baru, dan bukti transfer. Aktivasi dan tandai lunas bisa langsung dari tombol di chat.</span></span>
                </label>
                <div class="mt-6" x-show="telegram" x-cloak>
                    <details class="dk-fold mb-5">
                        <summary class="dk-btn dk-btn-outline dk-btn-sm">Cara menyambungkan</summary>
                        <ol class="dk-howto">
                            <li>Chat <a href="https://t.me/BotFather" target="_blank" rel="noopener" class="underline">@BotFather</a> di Telegram, kirim <code>/newbot</code>, lalu simpan <b>Bot Token</b>.</li>
                            <li>Buka bot barunya di Telegram dan kirim <code>/start</code> sekali.</li>
                            <li>Untuk <b>Chat ID</b>, buka <code>https://api.telegram.org/bot&lt;TOKEN&gt;/getUpdates</code> di browser dan cari <code>"chat":{"id": ...}</code>.</li>
                            <li>Isi token dan Chat ID di bawah, klik <b>Simpan</b>, lalu <b>Tes koneksi</b>.</li>
                            <li>Klik <b>Pasang webhook</b> supaya tombol di chat berfungsi. Situs wajib HTTPS.</li>
                        </ol>
                    </details>
                    <div class="dk-field">
                        <label for="telegram_bot_token" class="dk-label">Bot Token</label>
                        <input type="text" name="telegram_bot_token" id="telegram_bot_token" value="{{ old('telegram_bot_token', $telegramBotToken) }}" placeholder="contoh: 1234567890:AAH..." class="w-full dk-input" autocomplete="off" spellcheck="false" :required="telegram">
                        @error('telegram_bot_token') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                    <div class="dk-field">
                        <label for="telegram_chat_id" class="dk-label">Chat ID</label>
                        <input type="text" name="telegram_chat_id" id="telegram_chat_id" value="{{ old('telegram_chat_id', $telegramChatId) }}" placeholder="contoh: 123456789" class="w-full dk-input" autocomplete="off" :required="telegram">
                        <p class="dk-hint">Tujuan notifikasi, biasanya chat pribadi Anda dengan bot.</p>
                        @error('telegram_chat_id') <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                    @if($telegramWebhookUrl)
                        <div class="dk-field">
                            <p class="dk-label">URL Webhook</p>
                            <div class="dk-copy">
                                <code>{{ $telegramWebhookUrl }}</code>
                                <button type="button" class="dk-btn dk-btn-outline" data-copy="{{ $telegramWebhookUrl }}"><x-icon name="copy"/><span>Salin</span></button>
                            </div>
                        </div>
                    @endif
                    @if($telegramEnabled)
                        <div class="flex flex-wrap gap-2 mt-5">
                            <button type="submit" form="telegram-test" class="dk-btn dk-btn-outline">Tes koneksi</button>
                            <button type="submit" form="telegram-webhook" class="dk-btn dk-btn-outline">Pasang webhook</button>
                        </div>
                    @endif
                </div>
            </section>

            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title">AI Agent</h2>
                <p class="dk-hint mb-5">Untuk "Buat produk dengan AI Agent" di halaman Tambah Produk. Ambil API Key di <a href="https://fal.ai/dashboard/keys" target="_blank" rel="noopener" class="underline">fal.ai/dashboard/keys</a>. Kosongkan semuanya untuk mematikan AI Agent.</p>

                <div class="dk-field" x-data="falKeys()">
                    <p class="dk-label">API Key FAL.AI</p>
                    <p class="dk-hint">Key yang dipilih dipakai duluan. Kalau gagal atau saldonya habis, agent pindah ke key berikutnya.</p>
                    <div class="dk-keys">
                        <template x-for="(row, i) in rows" :key="row.id">
                            <div class="dk-inset p-4">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="fal_api_key_active" :value="i" x-model.number="active" :aria-label="'Pakai key ' + (i + 1) + ' lebih dulu'">
                                    <input type="password" name="fal_api_keys[]" x-model="row.key" placeholder="key_id:key_secret" :aria-label="'API key ' + (i + 1)" class="flex-1 min-w-0 dk-input" autocomplete="new-password">
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mt-3">
                                    <button type="button" class="dk-act dk-act--white" @click="check(row)" :disabled="row.checking" x-text="row.checking ? 'Mengecek...' : 'Cek saldo'"></button>
                                    <button type="button" class="dk-act dk-act--white dk-act--red" @click="remove(i)">Hapus</button>
                                    <span class="dk-badge dk-badge--violet" x-show="i === active">Dipakai duluan</span>
                                </div>
                                <p class="dk-hint" :class="row.error ? 'dk-neg' : 'dk-pos'" x-show="row.result" x-text="row.result" role="status"></p>
                            </div>
                        </template>
                    </div>
                    <button type="button" class="dk-btn dk-btn-outline dk-btn-sm mt-3" @click="add()"><x-icon name="plus"/>Tambah key</button>
                    @error('fal_api_keys') <p class="dk-err">{{ $message }}</p> @enderror
                    @error('fal_api_keys.*') <p class="dk-err">{{ $message }}</p> @enderror
                </div>

                @foreach([
                    'text' => ['fal_llm_model', 'Model Teks', $falLlmModel, FalAiService::DEFAULT_LLM_MODEL, ''],
                    'image' => ['fal_image_model', 'Model Gambar', $falImageModel, FalAiService::DEFAULT_IMAGE_MODEL, 'Supaya teks judul di gambar paling tajam, pakai fal-ai/ideogram/v3 atau fal-ai/nano-banana-pro.'],
                ] as $type => [$field, $label, $value, $default, $hint])
                    <div class="dk-field" x-data="falModels(@js($type))">
                        <label for="{{ $field }}" class="dk-label">{{ $label }} <span class="dk-optional">(opsional)</span></label>
                        <div class="flex gap-2">
                            <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $value) }}" placeholder="{{ $default }}" class="flex-1 min-w-0 dk-input" x-ref="model" spellcheck="false">
                            <button type="button" class="dk-btn dk-btn-outline" @click="load()" :disabled="loading" x-text="loading ? 'Memuat...' : 'Lihat model'"></button>
                        </div>
                        <select class="w-full dk-input mt-2" x-show="models.length" x-cloak @change="if ($event.target.value) $refs.model.value = $event.target.value" aria-label="Pilih {{ $label }}">
                            <option value="" x-text="'Pilih dari ' + models.length + ' model'"></option>
                            <template x-for="model in models" :key="model.id"><option :value="model.id" x-text="model.name === model.id ? model.id : model.name + ' (' + model.id + ')'"></option></template>
                        </select>
                        <p class="dk-err" x-show="error" x-cloak x-text="error"></p>
                        <p class="dk-hint">Kosongkan untuk memakai {{ $default }}. {{ $hint }}</p>
                        @error($field) <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </section>
        </div>
    </div>

    <div class="dk-savebar">
        <button type="submit" class="dk-btn dk-btn-primary">Simpan Pengaturan</button>
    </div>
</form>
<form method="POST" action="{{ route('admin.settings.telegram.test') }}" id="telegram-test">@csrf</form>
<form method="POST" action="{{ route('admin.settings.telegram.setup-webhook') }}" id="telegram-webhook">@csrf</form>

<script>
/* Semua jawaban AI Agent berbentuk { ok, message, ... }. */
async function askAgent(url, options = {}) {
    const res = await fetch(url, { ...options, headers: { 'Accept': 'application/json', ...options.headers } });
    const data = await res.json().catch(() => ({}));
    if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal (HTTP ' + res.status + ').');
    return data;
}
function falKeys() {
    const saved = @js($falApiKeys);
    let nextId = 1;
    const row = key => ({ id: nextId++, key, result: '', error: false, checking: false });
    return {
        rows: (saved.length ? saved : ['']).map(row),
        active: Math.max(0, saved.indexOf(@js($falApiKey))),
        add() { this.rows.push(row('')); },
        remove(i) {
            const activeId = this.rows[this.active]?.id;
            this.rows.splice(i, 1);
            if (!this.rows.length) this.add();
            this.active = Math.max(0, this.rows.findIndex(other => other.id === activeId));
        },
        async check(row) {
            row.error = false;
            row.result = '';
            row.checking = true;
            try {
                if (!row.key.trim()) throw new Error('Isi key dulu.');
                const data = await askAgent(@js(route('admin.ai-agent.balance')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ key: row.key }),
                });
                row.result = 'Saldo: ' + data.formatted;
            } catch (e) {
                row.error = true;
                row.result = e.message;
            }
            row.checking = false;
        },
    };
}
function falModels(type) {
    return {
        models: [], loading: false, error: '',
        async load() {
            this.loading = true;
            this.error = '';
            try {
                this.models = (await askAgent(@js(route('admin.ai-agent.models')) + '?type=' + type)).models;
            } catch (e) {
                this.error = e.message;
            }
            this.loading = false;
        },
    };
}
</script>
@endsection
