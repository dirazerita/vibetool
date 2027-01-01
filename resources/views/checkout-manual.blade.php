@extends('layouts.public')
@section('title', 'Instruksi Pembayaran - VibeTool.Id')

@section('content')
<div class="vt-wrap" x-data="{ showUpload: {{ $errors->has('proof') ? 'true' : 'false' }}, copied: '', copy(key, text) { navigator.clipboard.writeText(text).then(() => { this.copied = key; setTimeout(() => this.copied = '', 1800) }) } }">
    <div class="vt-land vt-land--narrow">
        <section class="vt-tile vt-dark vt-transfer c-7">
            <span class="vt-pill">Pesanan #{{ $order->id }}</span>
            <h1>Instruksi Pembayaran</h1>
            <div class="vt-transfer-sum">
                <span>Total yang harus ditransfer</span>
                <strong>Rp {{ number_format($order->amount, 0, ',', '.') }}</strong>
                <button type="button" class="vt-btn vt-btn--glass" @click="copy('sum', '{{ (int) $order->amount }}')"><x-icon name="copy" /> <span x-text="copied === 'sum' ? 'Tersalin' : 'Salin nominal'">Salin nominal</span></button>
            </div>
            <dl>
                <div><dt>Bank</dt><dd>{{ $bankInfo['bank_name'] ?: '-' }}</dd></div>
                <div>
                    <dt>Nomor Rekening</dt>
                    <dd>
                        <span class="vt-num" id="bank-account">{{ $bankInfo['bank_account'] ?: '-' }}</span>
                        @if($bankInfo['bank_account'])
                            <button type="button" class="vt-copy" @click="copy('acc', document.getElementById('bank-account').textContent.trim())"><x-icon name="copy" /> <span x-text="copied === 'acc' ? 'Tersalin' : 'Salin'">Salin</span></button>
                        @endif
                    </dd>
                </div>
                <div><dt>Atas Nama</dt><dd>{{ $bankInfo['bank_holder'] ?: '-' }}</dd></div>
                <div><dt>ID Pesanan</dt><dd class="vt-num">#{{ $order->id }}</dd></div>
            </dl>
        </section>

        <div class="vt-side c-5">
            <div class="vt-tile vt-item vt-item--tile">
                @if($order->product && $order->product->thumbnail)
                    <img src="{{ asset('storage/' . $order->product->thumbnail) }}" alt="{{ $order->product->title }}">
                @else
                    <span class="vt-ico"><x-icon name="card" /></span>
                @endif
                <h2>{{ $order->product->title ?? 'Produk' }}</h2>
            </div>

            @if($bankInfo['note'])
                <div class="vt-tile vt-note-amber">{{ $bankInfo['note'] }}</div>
            @endif

            <div class="vt-tile vt-steps">
                @if($order->status === 'paid')
                    <div class="vt-alert vt-alert-success">
                        <strong>Pembayaran sudah dikonfirmasi.</strong> Silakan akses produk dari menu <a href="{{ route('dashboard.purchases') }}" style="text-decoration: underline;">Pembelian Saya</a>.@if($order->license) Kunci lisensinya ada di <a href="{{ route('dashboard.licenses') }}" style="text-decoration: underline;">Lisensi Saya</a>.@endif
                    </div>
                @elseif($order->payment_proof)
                    <div class="vt-alert vt-alert-info">
                        <strong>Bukti transfer sudah diupload.</strong> Menunggu konfirmasi admin. Pesanan akan otomatis aktif setelah admin verifikasi.
                    </div>
                    <div>
                        <p class="vt-label">Bukti transfer terakhir:</p>
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti transfer" class="vt-proof">
                        </a>
                    </div>
                @endif

                @if($order->status === 'pending')
                    <button type="button" x-show="!showUpload" @click="showUpload = true" class="vt-btn vt-btn--ink vt-btn--lg vt-btn--block">
                        {{ $order->payment_proof ? 'Upload Ulang Bukti Transfer' : 'Saya Sudah Transfer' }}
                    </button>

                    <form x-show="showUpload" x-cloak x-transition method="POST" action="{{ route('checkout.manual.proof', $order->id) }}" enctype="multipart/form-data">
                        @csrf
                        <label for="proof" class="vt-label">Upload Bukti Transfer <span style="color: var(--vt-red);">*</span></label>
                        <input type="file" name="proof" id="proof" class="vt-file" accept="image/jpeg,image/png,image/webp" required>
                        <p class="vt-hint">Format: JPG, PNG, atau WEBP. Maksimal 5 MB.</p>
                        @error('proof') <p class="vt-error">{{ $message }}</p> @enderror
                        <div class="vt-row">
                            <button type="submit" class="vt-btn vt-btn--ink">Kirim Bukti Transfer</button>
                            <button type="button" @click="showUpload = false" class="vt-btn vt-btn--line">Batal</button>
                        </div>
                    </form>
                @endif

                @if($adminWhatsappLink)
                    <a href="{{ $adminWhatsappLink }}" target="_blank" rel="noopener" class="vt-btn vt-btn--wa vt-btn--lg vt-btn--block">
                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.817 11.817 0 018.413 3.488 11.824 11.824 0 013.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 01-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884a9.86 9.86 0 001.595 5.392l-.999 3.648 3.893-1.022zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                        Hubungi Admin via WhatsApp
                    </a>
                @endif

                <a href="{{ route('dashboard.purchases') }}" class="vt-btn vt-btn--line vt-btn--block">Lihat semua pembelian saya</a>

                @if($order->status === 'pending')
                    <form method="POST" action="{{ route('checkout.manual.cancel', $order->id) }}" onsubmit="return confirm('Batalkan pesanan #{{ $order->id }}? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf
                        <button type="submit" class="vt-btn vt-btn--quiet-red vt-btn--block">Batalkan Pesanan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
