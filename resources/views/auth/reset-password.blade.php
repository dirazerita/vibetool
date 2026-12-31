<x-guest-layout title="Password Baru">
    <h1>Buat password baru</h1>
    <p class="vt-auth-lead">Setelah disimpan, gunakan password ini untuk login.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="vt-field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="vt-field">
            <x-input-label for="password" value="Password baru" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="vt-field">
            <x-input-label for="password_confirmation" value="Ulangi password baru" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="vt-btn--lg vt-btn--block" style="margin-top: 24px;">Simpan password</x-primary-button>
    </form>
</x-guest-layout>
