@extends('layouts.dashboard')
@section('title', 'Pengaturan')

@section('content')
@php
    $socials = [
        'social_instagram' => ['Instagram', '@username'],
        'social_facebook' => ['Facebook', 'Username atau URL'],
        'social_twitter' => ['X (Twitter)', '@username'],
        'social_tiktok' => ['TikTok', '@username'],
        'social_youtube' => ['YouTube', 'URL channel'],
        'social_website' => ['Website', 'https://example.com'],
    ];
    $banks = ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB Niaga', 'Permata', 'Danamon', 'BSI', 'BTPN', 'Jago'];
@endphp
<div class="dk-head">
    <div>
        <h1>Pengaturan Profil</h1>
        <p>Data diri, rekening penarikan, dan privasi akun Anda.</p>
    </div>
</div>

<form method="POST" action="{{ route('dashboard.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="dk-bento">
        <section class="dk-card dk-pad c-4 dk-photo">
            <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : '' }}" alt="Foto profil" id="photo-preview" @if(! $user->profile_photo) hidden @endif>
            @unless($user->profile_photo)
                <span class="dk-initial" id="photo-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            @endunless
            <div>
                <label class="dk-btn dk-btn-outline">
                    <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" class="sr-only" onchange="previewPhoto(this)">
                    <x-icon name="upload"/>Upload Foto
                </label>
                <p class="dk-hint">JPG, PNG, atau WebP. Maksimal 2MB.</p>
                @error('profile_photo') <p class="dk-err">{{ $message }}</p> @enderror
                @if($user->profile_photo)
                    <label class="dk-check mt-3"><input class="dk-checkbox" type="checkbox" name="remove_photo" value="1">Hapus foto</label>
                @endif
            </div>
        </section>

        <section class="dk-card dk-pad c-8">
            <h2 class="dk-tile-title mb-4">Akun</h2>
            <div class="dk-grid-2">
                <div>
                    <label for="name" class="dk-label">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full dk-input" required>
                    @error('name') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="dk-label">Email</label>
                    <input type="email" id="email" value="{{ $user->email }}" class="w-full dk-input" disabled>
                </div>
            </div>
            <div class="mt-5">
                <label for="referral_code" class="dk-label">Kode Referral</label>
                <input type="text" name="referral_code" id="referral_code" value="{{ old('referral_code', $user->referral_code) }}" class="w-full dk-input uppercase" maxlength="20" pattern="[A-Za-z0-9]{4,20}" autocomplete="off" spellcheck="false" required>
                <p class="dk-hint">4-20 karakter, hanya huruf (A-Z) dan angka (0-9). Otomatis di-uppercase. Mengubah kode membuat link affiliate lama (?ref={{ $user->referral_code }}) tidak berlaku.</p>
                @error('referral_code') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="dk-card dk-pad c-7">
            <h2 class="dk-tile-title mb-4">Sosial Media</h2>
            <div class="dk-grid-2">
                @foreach($socials as $field => [$label, $hint])
                    <div>
                        <label for="{{ $field }}" class="dk-label">{{ $label }}</label>
                        <input type="{{ $field === 'social_website' ? 'url' : 'text' }}" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $user->{$field}) }}" class="w-full dk-input" placeholder="{{ $hint }}">
                        @error($field) <p class="dk-err">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </section>

        <div class="c-5 dk-stack" style="align-content: start">
            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title">Informasi Bank</h2>
                <p class="dk-hint mb-4">Komisi yang Anda tarik dikirim ke rekening ini.</p>
                <div class="dk-field">
                    <label for="bank_name" class="dk-label">Nama Bank</label>
                    <select name="bank_name" id="bank_name" class="w-full dk-input">
                        <option value="">Pilih Bank</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank }}" @selected(old('bank_name', $user->bank_name) === $bank)>{{ $bank }}</option>
                        @endforeach
                    </select>
                    @error('bank_name') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
                <div class="dk-field">
                    <label for="bank_account" class="dk-label">Nomor Rekening</label>
                    <input type="text" name="bank_account" id="bank_account" value="{{ old('bank_account', $user->bank_account) }}" class="w-full dk-input" inputmode="numeric" placeholder="1234567890">
                    @error('bank_account') <p class="dk-err">{{ $message }}</p> @enderror
                </div>
            </section>
            <section class="dk-card dk-pad">
                <h2 class="dk-tile-title mb-4">Privasi</h2>
                <label class="dk-check">
                    <input class="dk-checkbox" type="checkbox" name="show_upline_info" value="1" @checked(old('show_upline_info', $user->show_upline_info))>
                    <span>Tampilkan kontak saya ke downline
                        <span class="dk-hint block mt-1 font-normal">Kalau aktif, downline kamu bisa melihat kartu "Upline kamu" (nama, email, WhatsApp, dan tombol Hubungi Upline) di menu Produk mereka.</span>
                    </span>
                </label>
            </section>
        </div>
    </div>

    <button type="submit" class="dk-btn dk-btn-primary mt-5">Simpan Perubahan</button>
</form>

<script>
function previewPhoto(input) {
    if (!input.files || !input.files[0]) return;
    const photo = document.getElementById('photo-preview');
    photo.src = URL.createObjectURL(input.files[0]);
    photo.hidden = false;
    document.getElementById('photo-initial')?.remove();
}
</script>
@endsection
