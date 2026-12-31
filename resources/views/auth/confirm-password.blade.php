<x-guest-layout title="Konfirmasi Password">
    <h1>Konfirmasi password</h1>
    <p class="vt-auth-lead">Bagian ini dilindungi. Masukkan password Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="vt-field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="vt-btn--lg vt-btn--block" style="margin-top: 22px;">Konfirmasi</x-primary-button>
    </form>
</x-guest-layout>
