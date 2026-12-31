<x-guest-layout title="Daftar">
    <h1>Buat akun baru</h1>
    <p class="vt-auth-lead">Sudah punya akun? <a href="{{ route('login') }}" class="vt-a">Login</a></p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        @if(isset($ref) && $ref)
            <input type="hidden" name="ref" value="{{ $ref }}">
            <div class="vt-alert vt-alert-success" style="margin-bottom: 20px;">
                @if(isset($refMemberName) && $refMemberName)
                    Anda mendaftar melalui referral <strong>{{ $refMemberName }}</strong>
                @else
                    Anda diundang oleh affiliator dengan kode: <strong>{{ $ref }}</strong>
                @endif
            </div>
        @endif

        <div class="vt-field">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="vt-field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="vt-field">
            <x-input-label for="whatsapp_number" value="Nomor WhatsApp" />
            <x-text-input id="whatsapp_number" type="tel" name="whatsapp_number" :value="old('whatsapp_number')" placeholder="Contoh: 08123456789" autocomplete="tel" />
            <x-input-error :messages="$errors->get('whatsapp_number')" />
        </div>

        <div class="vt-field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="vt-field">
            <x-input-label for="password_confirmation" value="Ulangi password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="vt-btn--lg vt-btn--block" style="margin-top: 24px;">Daftar</x-primary-button>
    </form>
</x-guest-layout>
