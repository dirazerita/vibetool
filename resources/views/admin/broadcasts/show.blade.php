@extends('layouts.admin')
@section('title', 'Detail Broadcast')

@section('content')
@php
    $total = $broadcast->recipients_count;
    $percent = $total > 0 ? round($readCount * 100 / $total, 1) : 0;
@endphp
<div class="dk-head">
    <div>
        <a href="{{ route('admin.broadcasts.index') }}" class="dk-back"><x-icon name="back"/>Broadcast</a>
        <h1>Detail Broadcast</h1>
        <p>Terkirim {{ $broadcast->sent_at?->format('d M Y H:i') }}{{ $broadcast->admin ? ' oleh ' . $broadcast->admin->name : '' }}.</p>
    </div>
</div>

<div class="dk-split dk-split--flip mb-4">
    <div class="dk-stack">
        <div class="dk-stat-card dk-stat-card--lime">
            <p class="dk-stat-label">Sudah Dibaca ({{ $percent }}%)</p>
            <p class="dk-stat-value">{{ number_format($readCount, 0, ',', '.') }} dari {{ number_format($total, 0, ',', '.') }}</p>
        </div>
        <div class="dk-stat-card">
            <p class="dk-stat-label">Penerima</p>
            <p class="dk-stat-value">{{ $broadcast->audienceLabel() }}</p>
        </div>
    </div>

    <section class="dk-card dk-pad" style="align-self: stretch">
        <h2 class="dk-tile-title mb-4">Isi Pesan</h2>
        @if($broadcast->body)<div class="dk-bubble">{{ $broadcast->body }}</div>@endif
        @if($broadcast->hasAttachment())
            <a href="{{ route('admin.broadcasts.attachment', $broadcast) }}" class="{{ $broadcast->isImage() ? 'inline-block' : 'dk-file' }} mt-3" target="_blank">
                @if($broadcast->isImage())
                    <img src="{{ route('admin.broadcasts.attachment', $broadcast) }}" alt="{{ $broadcast->attachment_name }}" class="dk-wide-img">
                @else
                    <x-icon name="file"/>{{ $broadcast->attachment_name }} ({{ $broadcast->attachmentSizeHuman() }})
                @endif
            </a>
        @endif
    </section>
</div>

<section class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Daftar Penerima</h2></div>
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recipients as $recipient)
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell"><strong>{{ $recipient->user->name ?? 'Member dihapus' }}</strong><small><x-email :value="$recipient->user->email ?? ''"/></small></div>
                </td>
                <td>
                    @if($recipient->read_at)
                        <span class="dk-badge dk-badge--green">Dibaca {{ $recipient->read_at->diffForHumans() }}</span>
                    @else
                        <span class="dk-badge">Belum dibaca</span>
                    @endif
                </td>
                <td>
                    @if($recipient->user)<a href="{{ route('admin.messages.show', $recipient->user) }}" class="dk-act">Buka chat</a>@endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="dk-empty">Tidak ada penerima.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</section>
<div class="mt-4">{{ $recipients->links() }}</div>
@endsection
