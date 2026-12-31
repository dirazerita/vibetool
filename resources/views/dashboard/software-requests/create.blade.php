@extends('layouts.dashboard')
@section('title', 'Kirim Request Software')

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('dashboard.software-requests.index') }}"><x-icon name="back"/>Kembali</a>
        <h1>Kirim Request Software</h1>
        <p>Cerita aja apa adanya pakai bahasa sehari-hari. Tidak perlu bahasa teknis, tim kami yang akan terjemahkan ke bahasa programmer.</p>
    </div>
</div>

<form method="POST" action="{{ route('dashboard.software-requests.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="dk-bento">
        <div class="dk-card dk-q c-7">
            <label class="dk-label" for="title">Nama aplikasinya mau apa? <span class="dk-required">*</span></label>
            <p class="dk-hint">Tulis singkat saja, satu kalimat. <em>Contoh: "Aplikasi kasir warung kopi", "Software edit foto sederhana"</em></p>
            <input id="title" name="title" type="text" class="dk-input w-full" maxlength="200" required value="{{ old('title') }}" placeholder="Aplikasi kasir warung saya">
            @error('title') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-5">
            <label class="dk-label" for="target_users">Siapa yang akan pakai aplikasi ini? <span class="dk-required">*</span></label>
            <p class="dk-hint"><em>Contoh: "Saya sendiri", "Saya dan 2 karyawan", "Pelanggan saya yang mau pesan online"</em></p>
            <input id="target_users" name="target_users" type="text" class="dk-input w-full" maxlength="500" required value="{{ old('target_users') }}" placeholder="Saya sendiri, atau...">
            @error('target_users') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-6">
            <label class="dk-label" for="purpose">Cerita ya, aplikasi ini gunanya untuk apa? <span class="dk-required">*</span></label>
            <p class="dk-hint">Pakai bahasa sehari-hari, seperti cerita ke teman. Semakin detail semakin baik. <em>Contoh: "Saya jualan kopi di rumah, ingin punya aplikasi yang bisa catat pesanan, hitung uang masuk per hari, dan tahu menu mana yang paling laris."</em></p>
            <textarea id="purpose" name="purpose" class="dk-input w-full" rows="4" maxlength="5000" required placeholder="Cerita aplikasinya kira-kira untuk apa...">{{ old('purpose') }}</textarea>
            @error('purpose') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-6">
            <label class="dk-label" for="problem_to_solve">Masalahnya sekarang seperti apa? <span class="dk-required">*</span></label>
            <p class="dk-hint">Cerita kondisi sekarang dan kenapa butuh aplikasi. <em>Contoh: "Sekarang masih catat pesanan manual di buku. Sering hilang dan susah hitung total per hari. Mau yang otomatis."</em></p>
            <textarea id="problem_to_solve" name="problem_to_solve" class="dk-input w-full" rows="4" maxlength="5000" required placeholder="Sekarang masalahnya...">{{ old('problem_to_solve') }}</textarea>
            @error('problem_to_solve') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <fieldset class="dk-card dk-q c-7">
            <legend class="dk-label float-left">Aplikasinya jalan di mana? <span class="dk-required">*</span></legend>
            <p class="dk-hint">Pilih satu atau lebih. Kalau tidak tahu, pilih "Belum tahu".</p>
            <div class="dk-options">
                @foreach(\App\Models\SoftwareRequest::PLATFORMS as $key => $label)
                    <label class="dk-option">
                        <input class="dk-checkbox" type="checkbox" name="platforms[]" value="{{ $key }}" @checked(in_array($key, old('platforms', []), true))>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            @error('platforms') <p class="dk-err">{{ $message }}</p> @enderror
            @error('platforms.*') <p class="dk-err">{{ $message }}</p> @enderror
        </fieldset>

        <div class="dk-card dk-q c-5">
            <label class="dk-label" for="similar_apps">Ada aplikasi sejenis yang Anda kenal? <span class="dk-optional">(opsional)</span></label>
            <p class="dk-hint">Kalau tahu ada aplikasi yang mirip, tulis namanya. Kosongkan kalau tidak tahu, tidak masalah. <em>Contoh: "Mirip Moka POS tapi simpel", "Seperti Gojek tapi untuk laundry"</em></p>
            <input id="similar_apps" name="similar_apps" type="text" class="dk-input w-full" maxlength="500" value="{{ old('similar_apps') }}" placeholder="Mirip aplikasi apa? (boleh kosong)">
            @error('similar_apps') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-7">
            <label class="dk-label" for="key_features">Fitur penting apa saja yang harus ada? <span class="dk-required">*</span></label>
            <p class="dk-hint">Tulis satu per satu, sebanyak-banyaknya tidak apa-apa. Tidak perlu pakai bahasa teknis. <em>Contoh: bisa input pesanan dari HP, print struk otomatis, lihat laporan harian, simpan menu favorit pelanggan.</em></p>
            <textarea id="key_features" name="key_features" class="dk-input w-full" rows="6" maxlength="5000" required placeholder="1. ...&#10;2. ...&#10;3. ...">{{ old('key_features') }}</textarea>
            @error('key_features') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-5">
            <label class="dk-label" for="additional_notes">Catatan tambahan <span class="dk-optional">(opsional)</span></label>
            <p class="dk-hint">Hal lain yang ingin ditambahkan.</p>
            <textarea id="additional_notes" name="additional_notes" class="dk-input w-full" rows="3" maxlength="5000" placeholder="Hal lain yang ingin ditambahkan...">{{ old('additional_notes') }}</textarea>
            @error('additional_notes') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-4">
            <label class="dk-label" for="attachment">Lampiran <span class="dk-optional">(opsional)</span></label>
            <p class="dk-hint">Sketsa, mockup, atau screenshot referensi. Format gambar, PDF, atau dokumen, maks 5 MB.</p>
            <input id="attachment" name="attachment" type="file" class="dk-input w-full" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.csv,.txt">
            @error('attachment') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-4">
            <label class="dk-label" for="budget_range">Estimasi budget <span class="dk-optional">(opsional)</span></label>
            <p class="dk-hint">Kosongkan kalau belum tahu, tim kami yang akan estimasi.</p>
            <select id="budget_range" name="budget_range" class="dk-input w-full">
                <option value="">Pilih (opsional)</option>
                @foreach(\App\Models\SoftwareRequest::BUDGETS as $key => $label)
                    <option value="{{ $key }}" @selected(old('budget_range') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('budget_range') <p class="dk-err">{{ $message }}</p> @enderror
        </div>

        <div class="dk-card dk-q c-4">
            <label class="dk-label" for="urgency">Kapan butuhnya? <span class="dk-optional">(opsional)</span></label>
            <p class="dk-hint">Perkiraan saja, supaya kami bisa atur prioritas.</p>
            <select id="urgency" name="urgency" class="dk-input w-full">
                <option value="">Pilih (opsional)</option>
                @foreach(\App\Models\SoftwareRequest::URGENCIES as $key => $label)
                    <option value="{{ $key }}" @selected(old('urgency') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('urgency') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-wrap gap-2 mt-5">
        <button type="submit" class="dk-btn dk-btn-primary">Kirim Request</button>
        <a href="{{ route('dashboard.software-requests.index') }}" class="dk-btn dk-btn-outline">Batal</a>
    </div>
</form>
@endsection
