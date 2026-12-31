@extends('layouts.dashboard')
@section('title', 'Verifikasi Email')

@section('content')
<div class="dk-head">
    <div>
        <h1>Verifikasi Email</h1>
        <p>Tidak wajib untuk login, tapi wajib sebelum menarik komisi.</p>
    </div>
</div>

<div class="dk-bento">
    <section class="dk-card dk-pad c-4 dk-detail">
        <div>
            <h2>Alamat Email</h2>
            <p class="font-semibold">{{ auth()->user()->email }}</p>
        </div>
        <div>
            <h2>Status</h2>
            <span class="dk-badge {{ $isVerified ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $isVerified ? 'Terverifikasi' : 'Belum Terverifikasi' }}</span>
            @if($isVerified && $verifiedAt)
                <p class="dk-hint">Diverifikasi pada {{ $verifiedAt->format('d M Y H:i') }}</p>
            @endif
        </div>
        <div>
            <h2>Kenapa perlu verifikasi?</h2>
            <p class="dk-hint mt-0">Menjaga penarikan komisi tetap aman, dan memastikan notifikasi sampai ke email yang benar.</p>
        </div>
    </section>

    @if($isVerified)
        <section class="dk-hero vt-aurora c-8">
            <div>
                <h2 class="dk-hero-value" style="font-size: clamp(1.625rem, 3vw, 2.375rem); line-height: 1.2">Email Anda Sudah Terverifikasi</h2>
                <p class="dk-hero-note">Anda sudah bisa melakukan penarikan komisi.</p>
            </div>
            <div class="dk-hero-actions"><a href="{{ route('dashboard.withdrawals') }}" class="vt-btn vt-btn--lime">Halaman Penarikan</a></div>
        </section>
    @else
        <section class="dk-card dk-pad c-8" x-data="{ cooldown: {{ (int) $cooldownSeconds }} }" x-init="if(cooldown > 0) { let t = setInterval(() => { cooldown--; if(cooldown <= 0) clearInterval(t); }, 1000); }">
            <h2 class="dk-tile-title">1. Minta Kode Verifikasi</h2>
            <p class="dk-hint mb-4">
                @if($codeSentAt)
                    Kode terakhir dikirim {{ $codeSentAt->diffForHumans() }} ke <strong>{{ auth()->user()->email }}</strong>.
                    @if($codeExpiresAt && $codeExpiresAt->isFuture())
                        Kedaluwarsa dalam {{ $codeExpiresAt->diffForHumans(['parts' => 2, 'short' => true]) }}.
                    @endif
                @else
                    Kami kirim 6 digit kode ke <strong>{{ auth()->user()->email }}</strong>. Kode berlaku 15 menit.
                @endif
            </p>
            <form method="POST" action="{{ route('dashboard.email-verification.send') }}">
                @csrf
                <button type="submit" :disabled="cooldown > 0" class="dk-btn {{ $codeSentAt ? 'dk-btn-outline' : 'dk-btn-primary' }}">
                    <span x-show="cooldown <= 0" x-cloak>{{ $codeSentAt ? 'Kirim Ulang Kode' : 'Kirim Kode Verifikasi' }}</span>
                    <span x-show="cooldown > 0">Kirim ulang dalam <span x-text="cooldown"></span> detik</span>
                </button>
            </form>

            <form method="POST" action="{{ route('dashboard.email-verification.verify') }}" class="mt-8">
                @csrf
                <h2 class="dk-tile-title mb-3">2. Masukkan Kode</h2>
                <label for="code" class="dk-label">Kode 6 Digit</label>
                <input type="text" name="code" id="code" maxlength="6" minlength="6" pattern="[0-9]{6}" inputmode="numeric" class="w-full dk-input dk-code" placeholder="000000" required autocomplete="one-time-code">
                @error('code') <p class="dk-err">{{ $message }}</p> @enderror
                <button type="submit" class="dk-btn dk-btn-primary mt-4">Verifikasi Email</button>
            </form>
        </section>
    @endif
</div>
@endsection
