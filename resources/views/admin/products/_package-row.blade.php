{{-- Satu paket harga. $i: nomor baris (atau __i__ di dalam <template>), $pkg: isi paket. --}}
<div class="dk-inset p-4 package-row">
    @if(! empty($pkg['id']))<input type="hidden" name="packages[{{ $i }}][id]" value="{{ $pkg['id'] }}">@endif
    <div class="dk-grid-2">
        <div>
            <label for="pkg-label-{{ $i }}" class="dk-label">Label <span class="dk-optional">(opsional)</span></label>
            <input type="text" name="packages[{{ $i }}][label]" id="pkg-label-{{ $i }}" value="{{ $pkg['label'] ?? '' }}" placeholder="mis. Paket 1 Tahun" class="w-full dk-input">
        </div>
        <div>
            <label for="pkg-duration-{{ $i }}" class="dk-label">Durasi Lisensi</label>
            <select name="packages[{{ $i }}][duration_type]" id="pkg-duration-{{ $i }}" class="w-full dk-input">
                @foreach(['1_month' => '1 Bulan', '6_months' => '6 Bulan', '1_year' => '1 Tahun', 'lifetime' => 'Lifetime'] as $key => $label)
                    <option value="{{ $key }}" @selected(($pkg['duration_type'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="pkg-price-{{ $i }}" class="dk-label">Harga Jual (Rp)</label>
            <input type="number" name="packages[{{ $i }}][price]" id="pkg-price-{{ $i }}" value="{{ is_numeric($pkg['price'] ?? null) ? (float) $pkg['price'] : '' }}" step="1" min="0" class="w-full dk-input" data-paid required>
        </div>
        <div>
            <label for="pkg-compare-{{ $i }}" class="dk-label">Harga Coret (Rp) <span class="dk-optional">(opsional)</span></label>
            <input type="number" name="packages[{{ $i }}][compare_at_price]" id="pkg-compare-{{ $i }}" value="{{ is_numeric($pkg['compare_at_price'] ?? null) ? (float) $pkg['compare_at_price'] : '' }}" step="1" min="0" class="w-full dk-input">
        </div>
    </div>
    <div class="dk-row-between mt-4">
        {{-- Nilai 0 di kolom tersembunyi terkirim saat kotak tidak dicentang, supaya paket bisa dinonaktifkan. --}}
        <input type="hidden" name="packages[{{ $i }}][is_active]" value="0">
        <label class="dk-check"><input type="checkbox" name="packages[{{ $i }}][is_active]" value="1" @checked($pkg['is_active'] ?? true) class="dk-checkbox">Tampil ke member</label>
        <button type="button" class="dk-act dk-act--white dk-act--red" onclick="removePackageRow(this)">Hapus paket</button>
    </div>
</div>
