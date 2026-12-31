{{-- Formulir kupon. $coupon: null saat menambah. --}}
@php
    $coupon ??= null;
    if ($coupon) {
        // Produk yang sudah nonaktif tetap ditampilkan, supaya tidak ikut terlepas dari kupon saat disimpan.
        $products = $products->concat($coupon->products)->unique('id');
    }
    $type = old('discount_type', $coupon->discount_type ?? 'percent');
    $pickedProducts = array_map('intval', (array) old('products', $coupon ? $coupon->products->modelKeys() : []));
    $pickedMembers = array_values(array_filter(array_map('intval', (array) old('members', $coupon ? $coupon->members->modelKeys() : []))));
    $active = session()->hasOldInput() ? (bool) old('is_active') : ($coupon->is_active ?? true);
    $number = fn ($value) => $value === null ? '' : (float) $value;
@endphp
<form method="POST" action="{{ $coupon ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="dk-split">
    @csrf
    @if($coupon) @method('PUT') @endif

    <div class="dk-stack">
        <section class="dk-card dk-pad">
            <div class="dk-field">
                <label for="code" class="dk-label">Kode Kupon</label>
                <div class="flex gap-2">
                    <input type="text" name="code" id="code" value="{{ old('code', $coupon->code ?? '') }}" class="flex-1 min-w-0 dk-input uppercase" maxlength="50" autocomplete="off" spellcheck="false" required>
                    @unless($coupon)<button type="button" id="generate-code" class="dk-btn dk-btn-outline">Buat acak</button>@endunless
                </div>
                @error('code') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <div class="dk-field">
                <label for="name" class="dk-label">Nama / Deskripsi</label>
                <input type="text" name="name" id="name" value="{{ old('name', $coupon->name ?? '') }}" class="w-full dk-input" required>
                @error('name') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="dk-card dk-pad">
            <h2 class="dk-tile-title mb-4">Potongan</h2>
            <div class="dk-grid-2">
                <div>
                    <label for="discount_type" class="dk-label">Tipe Diskon</label>
                    <select name="discount_type" id="discount_type" class="w-full dk-input" required>
                        <option value="percent" @selected($type === 'percent')>Persen (%)</option>
                        <option value="fixed" @selected($type === 'fixed')>Nominal (Rp)</option>
                    </select>
                    @error('discount_type') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="discount_value" class="dk-label">Nilai Diskon</label>
                    <input type="number" name="discount_value" id="discount_value" value="{{ old('discount_value', $number($coupon?->discount_value)) }}" step="0.01" min="0" class="w-full dk-input" required>
                    @error('discount_value') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="min_purchase" class="dk-label">Minimal Pembelian (Rp)</label>
                    <input type="number" name="min_purchase" id="min_purchase" value="{{ old('min_purchase', $number($coupon->min_purchase ?? 0)) }}" step="0.01" min="0" class="w-full dk-input">
                    @error('min_purchase') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="max_uses" class="dk-label">Batas Pemakaian</label>
                    <input type="number" name="max_uses" id="max_uses" value="{{ old('max_uses', $coupon->max_uses ?? '') }}" min="1" class="w-full dk-input" placeholder="Tidak terbatas">
                    @if($coupon)<p class="dk-hint">Sudah dipakai {{ $coupon->used_count }} kali.</p>@endif
                    @error('max_uses') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="expired_at" class="dk-label">Berakhir</label>
                    <input type="datetime-local" name="expired_at" id="expired_at" value="{{ old('expired_at', $coupon?->expired_at?->format('Y-m-d\TH:i')) }}" class="w-full dk-input">
                    <p class="dk-hint">Kosongkan kalau tidak ada batas waktu.</p>
                    @error('expired_at') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="dk-card dk-pad" role="group" aria-labelledby="products-label">
            <h2 class="dk-tile-title" id="products-label">Produk</h2>
            <p class="dk-hint mb-4">Biarkan kosong kalau kupon berlaku untuk semua produk.</p>
            <div class="dk-pick-list">
                @foreach($products as $product)
                    <label class="dk-option">
                        <input type="checkbox" name="products[]" value="{{ $product->id }}" @checked(in_array($product->id, $pickedProducts, true))>
                        <span>{{ $product->title }}<small>Rp {{ number_format($product->price, 0, ',', '.') }}{{ $product->is_active ? '' : ', nonaktif' }}</small></span>
                    </label>
                @endforeach
            </div>
            @error('products') <p class="dk-err">{{ $message }}</p> @enderror
        </section>
    </div>

    <div class="dk-stack dk-sticky">
        <section class="dk-card dk-pad dk-save">
            <label class="dk-check mb-5">
                <input type="checkbox" name="is_active" value="1" @checked($active) class="dk-checkbox">
                <span>Kupon Aktif<span class="dk-hint block mt-1 font-normal">Kupon nonaktif tidak bisa dipakai saat checkout.</span></span>
            </label>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="dk-btn dk-btn-primary flex-1">{{ $coupon ? 'Update Kupon' : 'Simpan Kupon' }}</button>
                <a href="{{ route('admin.coupons.index') }}" class="dk-btn dk-btn-outline">Batal</a>
            </div>
        </section>

        <section class="dk-card dk-pad" x-data="memberPicker(@js($members->map->only(['id', 'name', 'email'])->values()), @js($pickedMembers))">
            <h2 class="dk-tile-title">Member</h2>
            <p class="dk-hint mb-4">Biarkan kosong kalau semua member boleh memakai kupon ini. Kupon milik upline juga bisa dipakai downline-nya.</p>
            <template x-for="id in selected" :key="id"><input type="hidden" name="members[]" :value="id"></template>
            <div class="dk-tags mb-3" x-show="selected.length" x-cloak>
                <template x-for="id in selected" :key="id">
                    <span class="dk-badge dk-badge--violet dk-badge--x"><span x-text="name(id)"></span><button type="button" @click="toggle(id)" :aria-label="'Lepas ' + name(id)">&times;</button></span>
                </template>
            </div>
            <input type="search" x-model="query" @keydown.enter.prevent placeholder="Cari nama atau email..." aria-label="Cari member" class="w-full dk-input">
            <div class="dk-pick-list mt-3" x-show="query.trim()" x-cloak>
                <template x-for="member in results" :key="member.id">
                    <label class="dk-option"><input type="checkbox" :checked="selected.includes(member.id)" @change="toggle(member.id)"><span><span x-text="member.name"></span><small x-text="member.email"></small></span></label>
                </template>
                <p class="dk-hint" x-show="!results.length">Tidak ada member yang cocok.</p>
            </div>
            @error('members') <p class="dk-err">{{ $message }}</p> @enderror
        </section>
    </div>
</form>

<script>
function memberPicker(all, selected) {
    return {
        selected, query: '',
        get results() {
            const q = this.query.toLowerCase().trim();
            return q ? all.filter(member => (member.name + ' ' + member.email).toLowerCase().includes(q)).slice(0, 30) : [];
        },
        name(id) { return all.find(member => member.id === id)?.name ?? 'Member #' + id; },
        toggle(id) { this.selected = this.selected.includes(id) ? this.selected.filter(other => other !== id) : [...this.selected, id]; },
    };
}
@unless($coupon)
document.getElementById('generate-code').addEventListener('click', async function () {
    const res = await fetch(@js(route('admin.coupons.generate-code')), {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
    });
    if (res.ok) document.getElementById('code').value = (await res.json()).code;
});
@endunless
</script>
