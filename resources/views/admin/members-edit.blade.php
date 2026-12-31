@extends('layouts.admin')
@section('title', 'Edit Member')

@section('content')
@php $isActive = ($user->status ?? 'active') === 'active'; @endphp
<div class="dk-head">
    <div>
        <a href="{{ route('admin.members') }}" class="dk-back"><x-icon name="back"/>Semua Member</a>
        <h1>Edit Member: {{ $user->name }}</h1>
    </div>
    <a href="{{ route('admin.members.show', $user) }}" class="dk-btn dk-btn-outline">Lihat detail</a>
</div>

<div class="dk-split">
    <form method="POST" action="{{ route('admin.members.update', $user) }}" class="dk-card dk-pad">
        @csrf @method('PUT')
        <div class="dk-field">
            <label for="name" class="dk-label">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full dk-input" required>
            @error('name') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field dk-grid-2">
            <div>
                <label for="email" class="dk-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full dk-input" required>
                @error('email') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="whatsapp_number" class="dk-label">Nomor WhatsApp</label>
                <input type="tel" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $user->whatsapp_number) }}" class="w-full dk-input" placeholder="Contoh: 08123456789">
                @error('whatsapp_number') <p class="dk-err">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="dk-field">
            <label for="referral_code" class="dk-label">Kode Referral</label>
            <input type="text" name="referral_code" id="referral_code" value="{{ old('referral_code', $user->referral_code) }}" class="w-full dk-input uppercase" required>
            @error('referral_code') <p class="dk-err">{{ $message }}</p> @enderror
            @if($referralCodeHistories->isNotEmpty())
                <p class="dk-hint">Pernah dipakai: {{ $referralCodeHistories->pluck('old_code')->filter()->unique()->take(5)->join(', ') }}. <a class="underline" href="#referral-history">Lihat riwayat</a></p>
            @endif
        </div>
        <div class="dk-field">
            <label for="upline_id" class="dk-label">Upline</label>
            <select name="upline_id" id="upline_id" class="w-full dk-input">
                <option value="">Tidak ada upline</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected(old('upline_id', $user->upline_id) == $member->id)>{{ $member->name }} ({{ $member->email }})</option>
                @endforeach
            </select>
            @error('upline_id') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field">
            <label for="password" class="dk-label">Password Baru <span class="dk-optional">(opsional)</span></label>
            <input type="password" name="password" id="password" class="w-full dk-input" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengubah">
            @error('password') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field">
            <input type="hidden" name="can_upload_product" value="0">
            <label class="dk-check">
                <input type="checkbox" name="can_upload_product" value="1" @checked(old('can_upload_product', $user->can_upload_product)) class="dk-checkbox">
                <span>Izinkan upload produk
                    <span class="dk-hint block mt-1 font-normal">Member bisa mengupload produk dari dashboard. Produk tetap harus disetujui admin.</span>
                </span>
            </label>
        </div>
        <div class="flex flex-wrap gap-2 mt-6">
            <button type="submit" class="dk-btn dk-btn-primary">Update Member</button>
            <a href="{{ route('admin.members') }}" class="dk-btn dk-btn-outline">Batal</a>
        </div>
    </form>

    <div class="dk-stack">
        <section class="dk-card dk-pad">
            <dl class="dk-rows mb-4">
                <div><dt>Status</dt><dd><span class="dk-badge {{ $isActive ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $isActive ? 'Aktif' : 'Belum aktif' }}</span></dd></div>
                <div><dt>Saldo</dt><dd>Rp {{ number_format($user->balance, 0, ',', '.') }}</dd></div>
                <div><dt>Bergabung</dt><dd>{{ $user->created_at->format('d M Y H:i') }}</dd></div>
            </dl>
            @if($isActive)
                <form method="POST" action="{{ route('admin.members.deactivate', $user) }}" data-confirm="Nonaktifkan member ini? Member tidak bisa login sampai diaktifkan kembali.">
                    @csrf @method('PATCH')
                    <button type="submit" class="dk-btn dk-btn-warning w-full">Nonaktifkan Member</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.members.activate', $user) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="dk-btn dk-btn-success w-full">Aktifkan Member</button>
                </form>
            @endif
        </section>

        <section id="referral-history" class="dk-card dk-pad">
            <h2 class="dk-tile-title">Riwayat Kode Referral</h2>
            @if($referralCodeHistories->isEmpty())
                <p class="dk-hint">Belum ada perubahan untuk member ini.</p>
            @else
                <ul class="dk-sublist mt-3">
                    @foreach($referralCodeHistories as $history)
                        <li>
                            <strong>{{ $history->old_code ?? '-' }} menjadi {{ $history->new_code }}</strong>
                            <span>{{ $history->created_at->format('d M Y H:i') }}, oleh {{ $history->changedBy->name ?? $history->changed_by_role }}{{ $history->ip_address ? ', IP ' . $history->ip_address : '' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection
