<x-guest-layout title="Login">
    <h1>Login ke akun Anda</h1>
    <p class="vt-auth-lead">Belum punya akun? <a href="{{ route('register') }}" class="vt-a">Daftar</a></p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="vt-field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="vt-field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="vt-auth-row">
            <label for="remember_me">
                <input id="remember_me" type="checkbox" class="vt-check" name="remember">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a class="vt-a" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <x-primary-button class="vt-btn--lg vt-btn--block">Login</x-primary-button>
    </form>
</x-guest-layout>
