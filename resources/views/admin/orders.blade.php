@extends('layouts.admin')
@section('title', 'Semua Pesanan')

@section('content')
<div x-data="affiliatePicker()">
<div class="dk-head">
    <div>
        <h1>Semua Pesanan</h1>
        <p>{{ number_format($orders->total(), 0, ',', '.') }} pesanan{{ $filter === 'needs_attribution' ? ' perlu koreksi komisi' : '' }}.</p>
    </div>
</div>

<nav class="dk-tabs" aria-label="Saring pesanan">
    <a href="{{ route('admin.orders') }}" class="dk-tab {{ empty($filter) ? 'is-on' : '' }}">Semua Pesanan</a>
    <a href="{{ route('admin.orders', ['filter' => 'needs_attribution']) }}" class="dk-tab {{ $filter === 'needs_attribution' ? 'is-on' : '' }}">Perlu Koreksi Komisi
        @if($needsAttributionCount > 0)<span class="dk-tab-n dk-tab-n--due">{{ $needsAttributionCount }}</span>@endif
    </a>
</nav>

@if($filter === 'needs_attribution')
    <p class="dk-alert dk-alert-info">Pesanan lunas ini memakai kupon tetapi belum punya affiliator. Klik <strong>Tetapkan pemilik kupon</strong> untuk mencairkan komisi pemilik kupon dan bonus upline-nya.</p>
@endif

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Pesanan</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Affiliator</th>
                <th class="text-right">Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php
                $suggestedOwner = $couponSuggestions[$order->id] ?? null;
                $memberInactive = $order->user && $order->user->status !== 'active';
                $isManual = $order->payment_method === 'manual';
                $proof = $order->payment_proof ? asset('storage/' . $order->payment_proof) : null;
                $pick = [
                    'id' => $order->id,
                    'url' => route('admin.orders.update-affiliate', $order->id),
                    'exclude' => $order->user_id,
                    'paid' => $order->status === 'paid',
                    'current' => $order->affiliate ? $order->affiliate->only(['id', 'name', 'email']) : null,
                ];
            @endphp
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell"><strong>#{{ $order->id }}</strong><small class="dk-num">{{ $order->created_at->format('d M Y H:i') }}</small></div>
                </td>
                <td>
                    <div class="dk-cell">
                        <span>{{ $order->user->name ?? '-' }}</span>
                        @if($memberInactive)<span class="dk-badge dk-badge--amber">Member Belum Aktif</span>@endif
                    </div>
                </td>
                <td>
                    <div class="dk-cell">
                        <span>{{ $order->product->title ?? '-' }}</span>
                        @if($order->coupon_code)
                            <small><span class="dk-badge dk-badge--violet">{{ $order->coupon_code }}</span>@if($order->discount_amount)<span class="dk-num">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>@endif</small>
                        @endif
                    </div>
                </td>
                <td>
                    <div class="dk-cell">
                        <span class="{{ $order->affiliate ? '' : 'dk-text-muted' }}">{{ $order->affiliate->name ?? 'Tanpa affiliator' }}</span>
                        @if($order->upline_id)<small>Upline: {{ $order->uplineUser->name ?? '-' }}</small>@endif
                        @if($suggestedOwner)
                            <form method="POST" action="{{ route('admin.orders.assign-coupon-owner', $order->id) }}"
                                  data-confirm="Tetapkan {{ $suggestedOwner->name }} (pemilik kupon {{ $order->coupon_code }}) sebagai affiliator pesanan #{{ $order->id }}? Komisi dan bonus upline akan dicairkan.">
                                @csrf
                                <button type="submit" class="dk-btn dk-btn-warning dk-btn-sm" title="Pemilik kupon {{ $order->coupon_code }}">Tetapkan pemilik kupon: {{ $suggestedOwner->name }}</button>
                            </form>
                        @endif
                        <button type="button" class="dk-act" data-open="affiliate-modal" @click="pick({{ Illuminate\Support\Js::from($pick) }})">Ubah affiliator</button>
                    </div>
                </td>
                <td class="text-right">
                    <div class="dk-cell dk-cell--end"><strong class="dk-num">Rp {{ number_format($order->amount, 0, ',', '.') }}</strong><small>{{ $isManual ? 'Manual' : 'Xendit' }}</small></div>
                </td>
                <td><x-status :value="$order->status"/></td>
                <td>
                    <div class="dk-cell">
                        @if($proof && $isManual && in_array($order->status, ['pending', 'paid'], true))
                            <a href="{{ $proof }}" target="_blank" class="dk-act">Lihat Bukti</a>
                        @endif
                        @if($order->status === 'pending' && $isManual)
                            @unless($proof)<span class="dk-badge dk-badge--amber">Belum upload bukti</span>@endunless
                            <form method="POST" action="{{ route('admin.orders.mark-paid', $order->id) }}"
                                  data-confirm="Tandai pesanan #{{ $order->id }} sebagai lunas? {{ $memberInactive ? 'Member "' . $order->user->name . '" sekaligus akan diaktifkan. ' : '' }}Komisi affiliator dan upline akan dicairkan.{{ $order->product?->isSoftware() ? ' Pembeli langsung mendapat kunci lisensi.' : '' }}">
                                @csrf
                                <button type="submit" class="dk-btn dk-btn-success dk-btn-sm"><x-icon name="check"/>{{ $memberInactive ? 'Aktifkan & Tandai Lunas' : 'Tandai Lunas' }}</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="dk-empty">{{ $filter === 'needs_attribution' ? 'Tidak ada pesanan yang perlu dikoreksi.' : 'Belum ada pesanan.' }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>

{{-- Satu jendela pilih affiliator untuk semua pesanan. Buka/tutup ditangani skrip di layouts/partials/shell. --}}
<div class="vt-modal" id="affiliate-modal" role="dialog" aria-modal="true" aria-labelledby="affiliate-title" hidden>
    <form method="POST" :action="order.url" class="dk-card dk-pad vt-modal-box dk-pick">
        @csrf
        @method('PUT')
        <div>
            <h2 class="dk-tile-title" id="affiliate-title">Ubah affiliator pesanan #<span x-text="order.id"></span></h2>
            <p class="dk-hint">Upline mengikuti upline dari affiliator yang dipilih.<span x-show="order.paid"> Komisi akan dihitung ulang.</span></p>
        </div>
        <input type="search" x-model="query" @input.debounce.300ms="search()" @keydown.enter.prevent placeholder="Cari nama atau email member..." class="w-full dk-input" aria-label="Cari member">
        <div class="dk-pick-list">
            <template x-if="order.current">
                <label class="dk-option"><input type="radio" name="affiliate_id" :value="order.current.id" x-model="picked"><span><span x-text="order.current.name"></span><small>Affiliator saat ini</small></span></label>
            </template>
            <label class="dk-option"><input type="radio" name="affiliate_id" value="" x-model="picked"><span>Tanpa affiliator</span></label>
            <template x-for="member in members" :key="member.id">
                <label class="dk-option"><input type="radio" name="affiliate_id" :value="member.id" x-model="picked"><span><span x-text="member.name"></span><small x-text="member.email"></small></span></label>
            </template>
            <p class="dk-hint" x-show="!loading && !members.length">Tidak ada member yang cocok.</p>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" class="dk-btn dk-btn-outline" data-close>Batal</button>
            <button type="submit" class="dk-btn dk-btn-primary">Simpan</button>
        </div>
    </form>
</div>
</div>

<script>
// Fungsi global supaya sudah siap saat modul Alpine (deferred) mulai membaca x-data.
function affiliatePicker() {
    return {
        order: {}, query: '', members: [], picked: '', loading: false,
        pick(order) {
            this.order = order;
            this.picked = order.current ? String(order.current.id) : '';
            this.query = '';
            this.search();
        },
        async search() {
            const order = this.order, query = this.query;
            const url = new URL('{{ route('admin.orders.members.search') }}', window.location.origin);
            url.searchParams.set('q', query);
            url.searchParams.set('exclude', order.exclude);
            this.loading = true;
            let found = [];
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (res.ok) found = await res.json();
            } catch (e) { /* daftar dibiarkan kosong */ }
            if (order !== this.order || query !== this.query) return; // sudah ada pencarian yang lebih baru
            this.members = found.filter(member => member.id !== order.current?.id);
            this.loading = false;
        },
    };
}
</script>
@endsection
