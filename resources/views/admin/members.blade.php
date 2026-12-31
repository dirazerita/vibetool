@extends('layouts.admin')
@section('title', 'Semua Member')

@section('content')
@php
    $search = request('search');
    $tabs = [
        ['Semua', null, null, ''],
        ['Email Terverifikasi', 'verified', $verifiedCount, ''],
        ['Belum Verifikasi', 'unverified', $unverifiedCount, 'dk-tab-n--due'],
    ];
@endphp
<div class="dk-head">
    <div>
        <h1>Semua Member</h1>
        <p>
            {{ number_format($members->total(), 0, ',', '.') }} member{{ $search ? ' cocok dengan "' . $search . '".' : '.' }}
            @if($search)<a href="{{ route('admin.members', array_filter(['verification' => $verification])) }}" class="dk-link">Hapus pencarian</a>@endif
        </p>
    </div>
    <form method="GET" action="{{ route('admin.members') }}" class="dk-search" role="search">
        @if($verification)<input type="hidden" name="verification" value="{{ $verification }}">@endif
        <input type="search" name="search" value="{{ $search }}" placeholder="Nama, email, WhatsApp, kode..." aria-label="Cari member" class="dk-input">
        <button type="submit" class="dk-btn dk-btn-primary">Cari</button>
    </form>
</div>

<nav class="dk-tabs" aria-label="Verifikasi Email">
    @foreach($tabs as [$label, $value, $count, $tone])
        <a href="{{ route('admin.members', array_filter(['search' => $search, 'verification' => $value])) }}" class="dk-tab {{ ($verification ?: null) === $value ? 'is-on' : '' }}">{{ $label }}
            @if($count !== null)<span class="dk-tab-n {{ $tone }}">{{ $count }}</span>@endif
        </a>
    @endforeach
</nav>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Status</th>
                <th>Referral</th>
                <th class="text-right">Saldo</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
            @php $isActive = ($member->status ?? 'active') === 'active'; @endphp
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell">
                        <a href="{{ route('admin.members.show', $member) }}">{{ $member->name }}</a>
                        <small><x-email :value="$member->email"/></small>
                        @if($member->whatsapp_number)<small>{{ $member->whatsapp_number }}</small>@endif
                        @if($member->intendedProduct)<small>Ingin beli: <a href="{{ route('product.show', $member->intendedProduct->slug) }}" target="_blank">{{ $member->intendedProduct->title }}, Rp {{ number_format($member->intendedProduct->price, 0, ',', '.') }}</a></small>@endif
                    </div>
                </td>
                <td>
                    <div class="dk-cell">
                        <span class="dk-badge {{ $isActive ? 'dk-badge--green' : 'dk-badge--amber' }}">{{ $isActive ? 'Aktif' : 'Belum aktif' }}</span>
                        @if($member->email_verified_at)
                            <small title="{{ $member->email_verified_at->format('d M Y H:i') }}">Email terverifikasi</small>
                        @else
                            <small class="dk-warn">Email belum diverifikasi</small>
                        @endif
                    </div>
                </td>
                <td>
                    <div class="dk-cell">
                        <span>{{ $member->referral_code }}</span>
                        <small>{{ $member->downlines_count }} downline</small>
                        @if($member->upline)<small>Upline: {{ $member->upline->name }}</small>@endif
                    </div>
                </td>
                <td class="dk-num text-right">Rp {{ number_format($member->balance, 0, ',', '.') }}</td>
                <td class="dk-num dk-text">{{ $member->created_at->format('d M Y') }}</td>
                <td>
                    <div class="dk-row-actions">
                        @unless($isActive)
                            <form method="POST" action="{{ route('admin.members.activate', $member) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="dk-act dk-act--green">Aktifkan</button>
                            </form>
                        @endunless
                        <a href="{{ route('admin.members.edit', $member) }}" class="dk-act">Edit</a>
                        <form method="POST" action="{{ route('admin.members.destroy', $member) }}" data-confirm="Hapus member {{ $member->name }}? Data komisi dan order terkait tidak akan dihapus.">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--red">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dk-empty">{{ $search || $verification ? 'Tidak ada member yang cocok.' : 'Belum ada member.' }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $members->links() }}</div>
@endsection
