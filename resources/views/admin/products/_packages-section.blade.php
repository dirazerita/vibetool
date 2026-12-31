{{--
    Paket harga per durasi lisensi. Dipakai di formulir produk admin.
    $existingPackages: daftar paket (id?, label, duration_type, price, compare_at_price?, is_active).
    Kosongkan daftar = produk memakai Harga Jual biasa.
--}}
<section class="dk-card dk-pad" id="packages-section" data-for="paid">
    <label class="dk-check">
        <input type="checkbox" id="packages_enabled" @checked($existingPackages) class="dk-checkbox">
        <span class="dk-tile-title">Paket harga per durasi lisensi
            <span class="dk-hint block mt-1 font-normal">Member memilih paket (mis. 1 Bulan, 6 Bulan, 1 Tahun) di landing page. Kalau aktif, Harga Jual dan Masa Berlaku Lisensi diabaikan.</span>
        </span>
    </label>
    <div id="packages-body" @if(! $existingPackages) hidden @endif>
        <div id="packages-list" class="dk-stack mt-5">
            @foreach($existingPackages as $pkg)
                @include('admin.products._package-row', ['i' => $loop->index, 'pkg' => $pkg])
            @endforeach
        </div>
        <button type="button" class="dk-btn dk-btn-outline mt-4" onclick="addPackageRow()"><x-icon name="plus"/>Tambah Paket</button>
    </div>
    <template id="package-row">@include('admin.products._package-row', ['i' => '__i__', 'pkg' => []])</template>
</section>

<script>
(function () {
    const list = document.getElementById('packages-list'), body = document.getElementById('packages-body'), toggle = document.getElementById('packages_enabled');
    // Nomor baris terus naik, supaya paket baru tidak menimpa paket lama setelah ada baris yang dihapus.
    let next = list.children.length;

    window.addPackageRow = () => {
        list.insertAdjacentHTML('beforeend', document.getElementById('package-row').innerHTML.replaceAll('__i__', next++));
    };
    window.removePackageRow = (button) => {
        button.closest('.package-row').remove();
        if (list.children.length) return;
        toggle.checked = false;
        toggle.dispatchEvent(new Event('change'));
    };
    toggle.addEventListener('change', () => {
        body.hidden = !toggle.checked;
        if (!toggle.checked) list.replaceChildren();
        else if (!list.children.length) addPackageRow();
    });
})();
</script>
