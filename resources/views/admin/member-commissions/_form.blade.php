{{-- Formulir komisi khusus. $memberCommission: null saat menambah (boleh beberapa produk sekaligus). --}}
@php
    $mc = $memberCommission ?? null;
    if ($mc) {
        // Member atau produk yang sudah nonaktif tetap bisa dipilih selama masih dipakai komisi ini.
        $members = $members->push($mc->user)->filter()->unique('id');
        $products = $products->push($mc->product)->filter()->unique('id');
    }
    $default = fn ($product) => sprintf(
        'Affiliator %s%% (belum beli %s%%), upline %s%% (belum beli %s%%)',
        (float) $product->commission_percent,
        (float) ($product->commission_percent_non_owner ?? $product->commission_percent),
        (float) $product->upline_percent,
        (float) ($product->upline_percent_non_owner ?? $product->upline_percent),
    );
    $picked = (string) old('product_id', $mc->product_id ?? '');
@endphp
<form method="POST" action="{{ $mc ? route('admin.member-commissions.update', $mc) : route('admin.member-commissions.store') }}" class="dk-split">
    @csrf
    @if($mc) @method('PUT') @endif

    <section class="dk-card dk-pad">
        <div class="dk-field">
            <label for="user_id" class="dk-label">Member</label>
            <select name="user_id" id="user_id" class="w-full dk-input" required>
                <option value="">Pilih member</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected(old('user_id', $mc->user_id ?? null) == $member->id)>{{ $member->name }} ({{ $member->email }})</option>
                @endforeach
            </select>
            @error('user_id') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        @if($mc)
            <div class="dk-field" x-data="{ id: @js($picked), rates: @js($products->mapWithKeys(fn ($product) => [$product->id => $default($product)])) }">
                <label for="product_id" class="dk-label">Produk</label>
                <select name="product_id" id="product_id" class="w-full dk-input" @change="id = $event.target.value" required>
                    <option value="">Pilih produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" @selected($picked === (string) $product->id)>{{ $product->title }}, Rp {{ number_format($product->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
                <p class="dk-hint" x-show="rates[id]">Tarif bawaan: <span x-text="rates[id]"></span>.</p>
                @error('product_id') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        @else
            <div class="dk-field" role="group" aria-labelledby="products-label">
                <div class="dk-row-between mb-3">
                    <p class="dk-label" id="products-label">Produk</p>
                    <div class="flex gap-2">
                        <button type="button" class="dk-act" onclick="checkProducts(true)">Pilih semua</button>
                        <button type="button" class="dk-act" onclick="checkProducts(false)">Kosongkan</button>
                    </div>
                </div>
                <div class="dk-pick-list">
                    @foreach($products as $product)
                        <label class="dk-option">
                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" @checked(in_array($product->id, (array) old('product_ids', [])))>
                            <span>{{ $product->title }}<small>{{ $default($product) }}</small></span>
                        </label>
                    @endforeach
                </div>
                @error('product_ids') <p class="dk-err">{{ $message }}</p> @enderror
                @error('product_ids.*') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        @endif
    </section>

    <section class="dk-card dk-pad dk-sticky">
        <h2 class="dk-tile-title">Tarif khusus</h2>
        <p class="dk-hint mb-5">{{ $mc ? 'Menggantikan' : 'Berlaku untuk semua produk yang dicentang, menggantikan' }} tarif bawaan. Kosongkan kalau tetap memakai tarif bawaan.</p>
        @foreach([
            'commission_percent' => ['Komisi Affiliator', 'Bagian dari harga produk saat member ini yang menjual.'],
            'upline_percent' => ['Bonus Upline', 'Bagian yang diterima member ini saat downline-nya yang menjual.'],
        ] as $field => [$label, $hint])
            <div class="dk-field">
                <label for="{{ $field }}" class="dk-label">{{ $label }}</label>
                <span class="dk-unit dk-unit--full" data-unit="%">
                    <input type="number" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, isset($mc->{$field}) ? (float) $mc->{$field} : '') }}" step="0.01" min="0" max="100" placeholder="Ikut bawaan" class="dk-input">
                </span>
                <p class="dk-hint">{{ $hint }}</p>
                @error($field) <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        @endforeach
        <div class="flex flex-wrap gap-2 mt-6">
            <button type="submit" class="dk-btn dk-btn-primary flex-1">Simpan</button>
            <a href="{{ route('admin.member-commissions.index') }}" class="dk-btn dk-btn-outline">Batal</a>
        </div>
    </section>
</form>

@unless($mc)
<script>
function checkProducts(on) {
    document.querySelectorAll('input[name="product_ids[]"]').forEach(box => { box.checked = on; });
}
</script>
@endunless
