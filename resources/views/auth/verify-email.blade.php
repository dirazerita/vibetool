<x-guest-layout title="Verifikasi Email">
    <h1>Cek email Anda</h1>
    <p class="vt-auth-lead">Klik link di email yang baru kami kirim untuk memverifikasi alamat email Anda. Belum menerimanya? Kirim ulang dari sini.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="vt-alert vt-alert-success" role="status" style="margin-bottom: 20px;">
            Link verifikasi baru sudah dikirim ke email yang Anda pakai saat mendaftar.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-primary-button class="vt-btn--lg vt-btn--block">Kirim ulang email verifikasi</x-primary-button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="margin-top: 10px;">
        @csrf
        <button type="submit" class="vt-btn vt-btn--line vt-btn--block">Keluar</button>
    </form>
</x-guest-layout>
