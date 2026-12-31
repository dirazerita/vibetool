<x-guest-layout title="Lupa Password">
    <h1>Lupa password?</h1>
    <p class="vt-auth-lead">Masukkan email akun Anda. Kami kirim link untuk membuat password baru.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="vt-field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="vt-btn--lg vt-btn--block" style="margin-top: 22px;">Kirim link reset password</x-primary-button>
    </form>

    <p class="vt-auth-foot">Sudah ingat? <a href="{{ route('login') }}" class="vt-a">Login</a></p>
</x-guest-layout>
