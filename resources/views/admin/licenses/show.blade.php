@extends('layouts.admin')
@section('title', 'Lisensi: ' . $product->title)

@section('content')
@php $maxDevices = (int) ($product->max_devices ?? 1); @endphp
<div x-data="{ license: {} }">
<div class="dk-head">
    <div>
        <a href="{{ route('admin.licenses') }}" class="dk-back"><x-icon name="back"/>Manajemen Lisensi</a>
        <h1>Lisensi: {{ $product->title }}</h1>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.licenses.guide', ['produk' => $product->slug]) }}" class="dk-btn dk-btn-outline"><x-icon name="book"/>Panduan lisensi</a>
        <a href="{{ route('admin.products.edit', $product) }}" class="dk-btn dk-btn-outline">Edit produk</a>
    </div>
</div>

@if($errors->any())
    <div class="dk-alert dk-alert-error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif

<div class="dk-grid-3 mb-4">
    <div class="dk-stat-card dk-stat-card--lime"><p class="dk-stat-label">Total Lisensi</p><p class="dk-stat-value">{{ number_format($licenses->total(), 0, ',', '.') }}</p></div>
    <div class="dk-stat-card"><p class="dk-stat-label">Order Belum Dapat Lisensi</p><p class="dk-stat-value">{{ number_format($pendingOrders->count(), 0, ',', '.') }}</p></div>
    <div class="dk-stat-card"><p class="dk-stat-label">Tersedia</p><p class="dk-stat-value">{{ number_format($availableCount, 0, ',', '.') }}</p></div>
</div>

<section class="dk-card dk-pad mb-4">
    <div class="dk-grid-2">
        <div>
            <p class="dk-label">Slug Produk</p>
            <div class="dk-copy">
                <code class="dk-key">{{ $product->slug }}</code>
                <button type="button" class="dk-btn dk-btn-outline" data-copy="{{ $product->slug }}"><x-icon name="copy"/><span>Salin</span></button>
            </div>
            <p class="dk-hint">Kode yang ditulis di software untuk mengenali produk ini. Ubah di <a href="{{ route('admin.products.edit', $product) }}#slug" class="underline">Edit Produk</a>, cara memakainya ada di <a href="{{ route('admin.licenses.guide', ['produk' => $product->slug]) }}" class="underline">panduan lisensi</a>.</p>
        </div>
        <form method="POST" action="{{ route('admin.licenses.max-devices', $product) }}">
            @csrf @method('PUT')
            <label for="max_devices" class="dk-label">Jumlah PC per Lisensi</label>
            <div class="flex items-center gap-2">
                <input type="number" name="max_devices" id="max_devices" min="1" max="100" value="{{ old('max_devices', $maxDevices) }}" class="flex-1 min-w-0 dk-input" required>
                <button type="submit" class="dk-btn dk-btn-primary">Simpan</button>
            </div>
            <p class="dk-hint">Berapa PC, laptop, atau HP yang boleh memakai satu kunci. Berlaku untuk semua kunci produk ini, termasuk yang sudah terjual. Batas ini bekerja kalau software mengirim ID perangkat, seperti di instruksi panduan.</p>
        </form>
    </div>
</section>

<div class="dk-split mb-4">
    <section class="dk-card dk-pad">
        <h2 class="dk-tile-title">Tambah Lisensi <span class="dk-optional">(opsional)</span></h2>
        <p class="dk-hint mb-5">Pembeli sudah otomatis mendapat kunci buatan VibeTool. Kunci yang ditempel di sini hanya tersimpan sebagai stok dan belum dibagikan ke pembeli.</p>
        <form method="POST" action="{{ route('admin.licenses.store', $product) }}">
            @csrf
            <div class="dk-field">
                <label for="keys" class="dk-label">Kunci Lisensi</label>
                <textarea name="keys" id="keys" rows="5" class="w-full dk-input dk-codebox" placeholder="LICENSE-XXXX-YYYY-ZZZZ&#10;LICENSE-AAAA-BBBB-CCCC" spellcheck="false" required>{{ old('keys') }}</textarea>
                <p class="dk-hint">Satu kunci per baris, bisa ditempel banyak sekaligus. Duplikat dilewati otomatis.</p>
            </div>
            <div class="dk-field">
                <label for="extra_info" class="dk-label">Instruksi Aktivasi <span class="dk-optional">(opsional)</span></label>
                <textarea name="extra_info" id="extra_info" rows="2" class="w-full dk-input" placeholder="Misal: buka www.example.com/activate lalu masukkan kunci di atas.">{{ old('extra_info') }}</textarea>
                <p class="dk-hint">Tampil ke member bersama kuncinya. Sama untuk semua kunci yang ditambah kali ini.</p>
            </div>
            <button type="submit" class="dk-btn dk-btn-primary mt-5">Tambah Lisensi</button>
        </form>
    </section>

    <section class="dk-card dk-pad">
        <h2 class="dk-tile-title">Belum mendapat lisensi</h2>
        @if($pendingOrders->isEmpty())
            <p class="dk-hint">Semua pesanan lunas sudah punya lisensi.</p>
        @else
            <p class="dk-hint mb-4">Pesanan sudah lunas. Kuncinya dibuat otomatis dan langsung diberikan ke pembeli.</p>
            <div class="dk-pick-list">
                @foreach($pendingOrders as $order)
                    <div class="dk-inset p-4">
                        <p class="dk-sub">{{ $order->user?->name ?? '-' }}</p>
                        <p class="dk-hint mt-0 mb-3" style="overflow-wrap: anywhere">{{ $order->user?->email }}<br>Order #{{ $order->id }}, {{ $order->created_at->format('d M Y H:i') }}</p>
                        <form method="POST" action="{{ route('admin.licenses.assign-order', $order) }}">
                            @csrf
                            <button type="submit" class="dk-btn dk-btn-primary dk-btn-sm"><x-icon name="key"/>Generate Lisensi</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>

<section class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Daftar Lisensi</h2></div>
    <table>
        <thead>
            <tr>
                <th>Kunci</th>
                <th>Status</th>
                <th>Member</th>
                <th>Masa Berlaku</th>
                <th>Perangkat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($licenses as $license)
            @php $assigned = $license->isAssigned(); @endphp
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell">
                        <strong class="dk-codebox" style="overflow-wrap: anywhere">{{ $license->key }}</strong>
                        @if($license->assigned_at)<small>Diberikan {{ $license->assigned_at->format('d M Y H:i') }}</small>@endif
                    </div>
                </td>
                <td><span class="dk-badge {{ $assigned ? '' : 'dk-badge--green' }}">{{ $assigned ? 'Terpakai' : 'Tersedia' }}</span></td>
                <td>
                    @if($license->user)
                        <div class="dk-cell">
                            <a href="{{ route('admin.members.show', $license->user) }}">{{ $license->user->name }}</a>
                            <small><x-email :value="$license->order_id ? 'Order #' . $license->order_id : $license->user->email"/></small>
                        </div>
                    @else
                        <span class="dk-text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if(! $assigned)
                        <span class="dk-text-muted">-</span>
                    @elseif($license->isLifetime())
                        <span class="dk-badge dk-badge--green">Lifetime</span>
                    @else
                        <div class="dk-cell">
                            <span class="dk-badge {{ $license->isExpired() ? 'dk-badge--red' : 'dk-badge--green' }}">{{ $license->isExpired() ? 'Kedaluwarsa' : 'Aktif' }}</span>
                            <small class="dk-num">s/d {{ $license->expires_at->format('d M Y') }}</small>
                        </div>
                    @endif
                </td>
                <td>
                    @if($assigned && $license->devices_count)
                        <button type="button" class="dk-act" data-open="devices-{{ $license->id }}">{{ $license->devices_count }} dari {{ $maxDevices }}</button>
                    @else
                        <span class="dk-text-muted">{{ $assigned ? '0 dari ' . $maxDevices : '-' }}</span>
                    @endif
                </td>
                <td>
                    <div class="dk-row-actions">
                        @if($assigned)
                            @php
                                $edit = [
                                    'url' => route('admin.licenses.update', $license),
                                    'key' => $license->key,
                                    'preset' => $license->isLifetime() ? 'lifetime' : 'custom',
                                    'date' => $license->expires_at?->format('Y-m-d\TH:i') ?? '',
                                ];
                            @endphp
                            <button type="button" class="dk-act" data-open="expiry-modal" @click="license = @js($edit)">Masa berlaku</button>
                        @endif
                        <form method="POST" action="{{ route('admin.licenses.destroy', $license) }}" data-confirm="Hapus lisensi {{ $license->key }}? Tindakan ini tidak bisa dibatalkan.">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--red">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dk-empty">Belum ada lisensi untuk produk ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</section>
<div class="mt-4">{{ $licenses->links() }}</div>

{{-- Jendela kecil: buka/tutup ditangani skrip di layouts/partials/shell --}}
<div class="vt-modal" id="expiry-modal" role="dialog" aria-modal="true" aria-labelledby="expiry-title" hidden>
    <form method="POST" :action="license.url" class="dk-card dk-pad vt-modal-box">
        @csrf @method('PUT')
        <h2 class="dk-tile-title" id="expiry-title">Ubah masa berlaku</h2>
        <p class="dk-hint mb-5" style="overflow-wrap: anywhere" x-text="license.key"></p>
        <div class="dk-field">
            <label for="duration_preset" class="dk-label">Durasi</label>
            <select name="duration_preset" id="duration_preset" class="w-full dk-input" x-model="license.preset">
                <option value="1_month">1 bulan sejak diberikan</option>
                <option value="6_months">6 bulan sejak diberikan</option>
                <option value="1_year">1 tahun sejak diberikan</option>
                <option value="lifetime">Lifetime</option>
                <option value="custom">Pilih tanggal sendiri</option>
            </select>
        </div>
        <div class="dk-field" x-show="license.preset === 'custom'">
            <label for="expires_at" class="dk-label">Berlaku sampai</label>
            <input type="datetime-local" name="expires_at" id="expires_at" class="w-full dk-input" x-model="license.date" :required="license.preset === 'custom'">
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="dk-btn dk-btn-outline" data-close>Batal</button>
            <button type="submit" class="dk-btn dk-btn-primary">Simpan</button>
        </div>
    </form>
</div>

@foreach($licenses as $license)
    @continue(! $license->isAssigned() || ! $license->devices_count)
    <div class="vt-modal" id="devices-{{ $license->id }}" role="dialog" aria-modal="true" aria-labelledby="devices-title-{{ $license->id }}" hidden>
        <div class="dk-card dk-pad vt-modal-box">
            <h2 class="dk-tile-title" id="devices-title-{{ $license->id }}">Perangkat terdaftar</h2>
            <p class="dk-hint mb-4" style="overflow-wrap: anywhere">{{ $license->key }}</p>
            <div class="dk-pick-list">
                @foreach($license->devices as $device)
                    <div class="dk-inset p-4">
                        <p class="dk-sub mt-0">{{ $device->label ?: 'Perangkat tanpa nama' }}</p>
                        <p class="dk-hint mt-1" style="overflow-wrap: anywhere">
                            {{ Str::limit($device->fingerprint, 60) }}<br>
                            Terakhir aktif {{ $device->last_seen_at?->format('d M Y H:i') ?? '-' }}, terdaftar {{ $device->first_seen_at?->format('d M Y H:i') ?? '-' }}{{ $device->ip_address ? ', IP ' . $device->ip_address : '' }}
                        </p>
                        <form method="POST" action="{{ route('admin.licenses.devices.destroy', [$license, $device]) }}" class="mt-3" data-confirm="Lepas perangkat ini? Lisensi tetap aktif, hanya perangkat ini yang dilepas.">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--white dk-act--red">Lepas perangkat</button>
                        </form>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-wrap justify-end gap-2 mt-6">
                <form method="POST" action="{{ route('admin.licenses.reset-devices', $license) }}" data-confirm="Lepas semua perangkat dari lisensi {{ $license->key }}? Pembeli harus mengaktifkan ulang.">
                    @csrf
                    <button type="submit" class="dk-btn dk-btn-warning">Lepas semua perangkat</button>
                </form>
                <button type="button" class="dk-btn dk-btn-outline" data-close>Tutup</button>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
