@extends('layouts.admin')
@section('title', 'Lisensi: ' . $product->title)

@section('content')
@php
    $maxDevices = max(1, (int) $product->max_devices);
    $newKeys = session('new_keys');
@endphp
<div x-data="{ license: {} }">
<div class="dk-head">
    <div>
        <a href="{{ route('admin.licenses') }}" class="dk-back"><x-icon name="back"/>Manajemen Lisensi</a>
        <h1>Lisensi: {{ $product->title }}</h1>
        <p>Pembeli di website otomatis mendapat kunci begitu pesanannya lunas. Anda tidak perlu membuatkannya.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.licenses.guide', ['produk' => $product->slug]) }}" class="dk-btn dk-btn-outline"><x-icon name="book"/>Panduan lisensi</a>
        <a href="{{ route('admin.products.edit', $product) }}" class="dk-btn dk-btn-outline">Edit produk</a>
    </div>
</div>

@if($errors->any())
    <div class="dk-alert dk-alert-error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif

@if($newKeys)
    <section class="dk-card dk-pad mb-4" role="status">
        <div class="dk-row-between mb-3">
            <h2 class="dk-tile-title">{{ count($newKeys) }} lisensi dibuat</h2>
            <button type="button" class="dk-btn dk-btn-primary" data-copy-from="new-keys"><x-icon name="copy"/><span>{{ count($newKeys) > 1 ? 'Salin semua' : 'Salin' }}</span></button>
        </div>
        <div class="dk-copytext dk-codebox" id="new-keys" tabindex="0" role="region" aria-label="Kunci baru">{{ implode("\n", $newKeys) }}</div>
        <p class="dk-hint">Sudah bisa dipakai di software. Kuncinya juga bisa disalin dari daftar di bawah.</p>
    </section>
@endif

<div class="dk-grid-3 mb-4">
    <div class="dk-stat-card dk-stat-card--lime"><p class="dk-stat-label">Total Lisensi</p><p class="dk-stat-value">{{ number_format($licenses->total(), 0, ',', '.') }}</p></div>
    <div class="dk-stat-card"><p class="dk-stat-label">Order Belum Dapat Lisensi</p><p class="dk-stat-value">{{ number_format($pendingOrders->count(), 0, ',', '.') }}</p></div>
    <div class="dk-stat-card"><p class="dk-stat-label">Belum Dipakai</p><p class="dk-stat-value">{{ number_format($availableCount, 0, ',', '.') }}</p></div>
</div>

@if($pendingOrders->isNotEmpty())
    <section class="dk-card dk-pad mb-4">
        <h2 class="dk-tile-title">Belum mendapat lisensi</h2>
        <p class="dk-hint mb-4">Pesanan ini lunas sebelum produknya bertipe Software, atau kuncinya pernah dihapus. Klik Generate Lisensi, lalu kuncinya langsung masuk ke akun pembeli.</p>
        <div class="dk-cards">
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
    </section>
@endif

<div class="dk-split dk-split--flip mb-4">
    <div class="dk-stack">
        <section class="dk-card dk-pad">
            <div class="dk-row-between mb-5">
                <h2 class="dk-tile-title">Kunci pembeli website</h2>
                <span class="dk-badge dk-badge--green">Otomatis</span>
            </div>
            <form method="POST" action="{{ route('admin.licenses.max-devices', $product) }}">
                @csrf @method('PUT')
                <label for="max_devices" class="dk-label">Jumlah PC per Lisensi</label>
                <div class="flex items-center gap-2">
                    <input type="number" name="max_devices" id="max_devices" min="1" max="100" value="{{ old('max_devices', $maxDevices) }}" class="flex-1 min-w-0 dk-input" required>
                    <button type="submit" class="dk-btn dk-btn-outline">Simpan</button>
                </div>
                <p class="dk-hint">Berlaku juga untuk kunci yang sudah terjual, kecuali yang jumlah PC-nya diubah sendiri di daftar.</p>
            </form>
            <p class="dk-label mt-5">Masa Berlaku</p>
            <p class="dk-hint mt-0">{{ $buyerDuration }}. Ubah di <a href="{{ route('admin.products.edit', $product) }}#license_duration" class="underline">Edit Produk</a>.</p>
        </section>

        <section class="dk-card dk-pad">
            <p class="dk-label">Slug Produk</p>
            <div class="dk-copy">
                <code class="dk-key">{{ $product->slug }}</code>
                <button type="button" class="dk-btn dk-btn-outline" data-copy="{{ $product->slug }}"><x-icon name="copy"/><span>Salin</span></button>
            </div>
            <p class="dk-hint">Kode yang ditulis di software untuk mengenali produk ini. Ubah di <a href="{{ route('admin.products.edit', $product) }}#slug" class="underline">Edit Produk</a>, cara memakainya ada di <a href="{{ route('admin.licenses.guide', ['produk' => $product->slug]) }}" class="underline">panduan lisensi</a>.</p>
        </section>
    </div>

    <section class="dk-card dk-pad h-full">
        <h2 class="dk-tile-title">Buat Lisensi untuk Keperluan Lain</h2>
        <p class="dk-hint mb-5">Misalnya untuk pembeli di luar website, hadiah, atau uji coba. Kuncinya dibuat otomatis dan langsung bisa dipakai di software.</p>
        <form method="POST" action="{{ route('admin.licenses.store', $product) }}" x-data="{ own: @js((bool) old('keys')) }">
            @csrf
            <div class="dk-grid-2">
                <div>
                    <label for="device_limit" class="dk-label">Jumlah PC</label>
                    <input type="number" name="device_limit" id="device_limit" min="1" max="100" value="{{ old('device_limit', $maxDevices) }}" class="w-full dk-input" required>
                    <p class="dk-hint">Berapa PC, laptop, atau HP yang boleh memakai satu kunci. Software-nya harus mengirim ID perangkat, seperti di <a href="{{ route('admin.licenses.guide', ['produk' => $product->slug]) }}" class="underline">panduan lisensi</a>.</p>
                </div>
                <div>
                    <label for="duration" class="dk-label">Masa Berlaku</label>
                    <select name="duration" id="duration" class="w-full dk-input">
                        @foreach($durations as $value => $label)
                            <option value="{{ $value }}" @selected(old('duration', $product->license_duration) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="dk-hint">Dihitung sejak kunci pertama kali dipakai.</p>
                </div>
                <div x-show="!own">
                    <label for="count" class="dk-label">Jumlah Lisensi</label>
                    <input type="number" name="count" id="count" min="1" max="100" value="{{ old('count', 1) }}" class="w-full dk-input" required :disabled="own">
                    <p class="dk-hint">Satu kunci untuk satu pembeli, paling banyak 100 sekali buat.</p>
                </div>
                <div>
                    <label for="owner_name" class="dk-label">Nama Pemilik <span class="dk-optional">(opsional)</span></label>
                    <input type="text" name="owner_name" id="owner_name" maxlength="100" value="{{ old('owner_name') }}" class="w-full dk-input" placeholder="Misal: Budi" autocomplete="off">
                    <p class="dk-hint">Tampil di software dan di daftar lisensi.</p>
                </div>
            </div>
            <div class="mt-5" x-show="own" x-cloak>
                <label for="keys" class="dk-label">Kunci Lisensi</label>
                <textarea name="keys" id="keys" rows="4" class="w-full dk-input dk-codebox" placeholder="LICENSE-XXXX-YYYY-ZZZZ&#10;LICENSE-AAAA-BBBB-CCCC" spellcheck="false" :required="own" :disabled="!own">{{ old('keys') }}</textarea>
                <p class="dk-hint">Satu kunci per baris, bisa ditempel banyak sekaligus.</p>
            </div>
            <div class="flex flex-wrap gap-2 mt-5">
                <button type="submit" class="dk-btn dk-btn-primary"><x-icon name="key"/>Buat Lisensi</button>
                <button type="button" class="dk-btn dk-btn-outline" @click="own = !own" x-text="own ? 'Kembali ke kunci otomatis' : 'Pakai kunci sendiri'">Pakai kunci sendiri</button>
            </div>
        </form>
    </section>
</div>

<section class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Daftar Lisensi</h2></div>
    <table>
        <thead>
            <tr>
                <th>Kunci</th>
                <th>Status</th>
                <th>Pemilik</th>
                <th>Masa Berlaku</th>
                <th>Perangkat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($licenses as $license)
            @php
                $made = $license->duration !== null; // dibuat admin, bukan dari pesanan
                $since = $license->assigned_at?->format('d M Y');
            @endphp
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell">
                        <strong class="dk-codebox" style="overflow-wrap: anywhere">{{ $license->key }}</strong>
                        <small>{{ ! $since ? 'Dibuat' : ($made ? 'Dipakai sejak' : 'Diberikan') }} {{ ($license->assigned_at ?? $license->created_at)->format('d M Y H:i') }}</small>
                    </div>
                </td>
                <td><span class="dk-badge {{ $license->isAssigned() ? '' : 'dk-badge--green' }}">{{ $license->isAssigned() ? 'Terpakai' : 'Belum dipakai' }}</span></td>
                <td>
                    @if($license->user)
                        <div class="dk-cell">
                            <a href="{{ route('admin.members.show', $license->user) }}">{{ $license->user->name }}</a>
                            <small><x-email :value="$license->order_id ? 'Order #' . $license->order_id : $license->user->email"/></small>
                        </div>
                    @elseif($made)
                        <div class="dk-cell">
                            @if($license->owner_name)<span style="overflow-wrap: anywhere">{{ $license->owner_name }}</span>@endif
                            <small>Dibuat admin</small>
                        </div>
                    @else
                        <span class="dk-text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($license->isLifetime())
                        <span class="dk-badge dk-badge--green">Lifetime</span>
                    @elseif(! $license->expires_at)
                        <div class="dk-cell">
                            <span class="dk-badge">{{ $durations[$license->duration] ?? $license->duration }}</span>
                            <small>sejak pertama dipakai</small>
                        </div>
                    @else
                        <div class="dk-cell">
                            <span class="dk-badge {{ $license->isExpired() ? 'dk-badge--red' : 'dk-badge--green' }}">{{ $license->isExpired() ? 'Kedaluwarsa' : 'Aktif' }}</span>
                            <small class="dk-num">s/d {{ $license->expires_at->format('d M Y') }}</small>
                        </div>
                    @endif
                </td>
                <td>
                    @if($license->devices_count)
                        <button type="button" class="dk-act" data-open="devices-{{ $license->id }}">{{ $license->devices_count }} dari {{ $license->maxDevices() }}</button>
                    @else
                        <span class="dk-text-muted">0 dari {{ $license->maxDevices() }}</span>
                    @endif
                </td>
                <td>
                    <div class="dk-row-actions">
                        @php
                            $edit = [
                                'url' => route('admin.licenses.update', $license),
                                'key' => $license->key,
                                'devices' => $license->maxDevices(),
                                'preset' => '',
                                'now' => $license->isLifetime() ? 'Lifetime' : ($license->expires_at ? 'sampai '.$license->expires_at->format('d M Y') : $durations[$license->duration] ?? $license->duration),
                                'since' => 'Dihitung sejak kunci '.($made ? 'pertama kali dipakai' : 'diberikan').($since ? ', '.$since : '').'.',
                                'date' => $license->expires_at?->format('Y-m-d\TH:i') ?? '',
                                'made' => $made,
                                'owner' => $license->owner_name ?? '',
                            ];
                        @endphp
                        <button type="button" class="dk-act" data-copy="{{ $license->key }}">Salin</button>
                        <button type="button" class="dk-act" data-open="edit-modal" @click="license = @js($edit)">Ubah</button>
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
<div class="vt-modal" id="edit-modal" role="dialog" aria-modal="true" aria-labelledby="edit-title" hidden>
    <form method="POST" :action="license.url" class="dk-card dk-pad vt-modal-box">
        @csrf @method('PUT')
        <h2 class="dk-tile-title" id="edit-title">Ubah lisensi</h2>
        <p class="dk-hint" style="overflow-wrap: anywhere" x-text="license.key"></p>
        <div class="dk-field mt-5">
            <label for="edit-devices" class="dk-label">Jumlah PC</label>
            <input type="number" name="max_devices" id="edit-devices" min="1" max="100" class="w-full dk-input" x-model="license.devices" required>
            <p class="dk-hint">Hanya untuk kunci ini.</p>
        </div>
        <div class="dk-field">
            <label for="duration_preset" class="dk-label">Masa Berlaku</label>
            <select name="duration_preset" id="duration_preset" class="w-full dk-input" x-model="license.preset">
                <option value="" x-text="'Tetap ' + license.now"></option>
                @foreach($durations as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
                <option value="custom">Pilih tanggal sendiri</option>
            </select>
            <p class="dk-hint" x-show="license.preset && !['lifetime', 'custom'].includes(license.preset)" x-text="license.since"></p>
        </div>
        <div class="dk-field" x-show="license.preset === 'custom'">
            <label for="expires_at" class="dk-label">Berlaku sampai</label>
            <input type="datetime-local" name="expires_at" id="expires_at" max="2037-12-31T23:59" class="w-full dk-input" x-model="license.date" :required="license.preset === 'custom'">
        </div>
        <div class="dk-field" x-show="license.made">
            <label for="edit-owner" class="dk-label">Nama Pemilik <span class="dk-optional">(opsional)</span></label>
            <input type="text" name="owner_name" id="edit-owner" maxlength="100" class="w-full dk-input" x-model="license.owner" :disabled="!license.made" autocomplete="off">
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="dk-btn dk-btn-outline" data-close>Batal</button>
            <button type="submit" class="dk-btn dk-btn-primary">Simpan</button>
        </div>
    </form>
</div>

@foreach($licenses as $license)
    @continue(! $license->devices_count)
    <div class="vt-modal" id="devices-{{ $license->id }}" role="dialog" aria-modal="true" aria-labelledby="devices-title-{{ $license->id }}" hidden>
        <div class="dk-card dk-pad vt-modal-box">
            <h2 class="dk-tile-title" id="devices-title-{{ $license->id }}">Perangkat terdaftar</h2>
            <p class="dk-hint" style="overflow-wrap: anywhere">{{ $license->key }}</p>
            <div class="dk-pick-list mt-4">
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
