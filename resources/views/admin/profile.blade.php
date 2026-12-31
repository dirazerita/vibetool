@extends('layouts.admin')
@section('title', 'Profil Saya')

@section('content')
<div class="dk-head">
    <div>
        <h1>Profil Saya</h1>
        <p>Nama, email login, dan password akun admin.</p>
    </div>
</div>

<div class="dk-cards dk-cards--wide" style="align-items: start">
    <form method="POST" action="{{ route('admin.profile.update') }}" class="dk-card dk-pad">
        @csrf @method('PUT')
        <h2 class="dk-tile-title mb-4">Info Akun</h2>
        <div class="dk-field">
            <label for="name" class="dk-label">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full dk-input" autocomplete="name" required>
            @error('name') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field">
            <label for="email" class="dk-label">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full dk-input" autocomplete="email" required>
            <p class="dk-hint">Dipakai untuk login ke panel admin.</p>
            @error('email') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="dk-btn dk-btn-primary mt-6">Simpan Profil</button>
    </form>

    <form method="POST" action="{{ route('admin.profile.password.update') }}" class="dk-card dk-pad">
        @csrf @method('PUT')
        <h2 class="dk-tile-title mb-4">Ubah Password</h2>
        <div class="dk-field">
            <label for="current_password" class="dk-label">Password Lama</label>
            <input type="password" name="current_password" id="current_password" class="w-full dk-input" autocomplete="current-password" required>
            @error('current_password') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field">
            <label for="password" class="dk-label">Password Baru</label>
            <input type="password" name="password" id="password" class="w-full dk-input" autocomplete="new-password" required>
            <p class="dk-hint">Minimal 8 karakter. Campur huruf, angka, dan simbol supaya kuat.</p>
            @error('password') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field">
            <label for="password_confirmation" class="dk-label">Ulangi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full dk-input" autocomplete="new-password" required>
        </div>
        <button type="submit" class="dk-btn dk-btn-primary mt-6">Ubah Password</button>
    </form>
</div>
@endsection
