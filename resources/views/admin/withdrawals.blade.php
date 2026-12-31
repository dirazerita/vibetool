@extends('layouts.admin')
@section('title', 'Proses Penarikan')

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    [$pending, $done] = $withdrawals->getCollection()->partition(fn ($withdrawal) => $withdrawal->status === 'pending');
@endphp
<div class="dk-head">
    <div>
        <h1>Proses Penarikan</h1>
        <p>Transfer dulu ke rekening member, lalu setujui sambil melampirkan buktinya.</p>
    </div>
</div>

@if($errors->any())
    <div class="dk-alert dk-alert-error" role="alert">{{ $errors->first() }}</div>
@endif

@if($pending->isNotEmpty())
    <h2 class="dk-tile-title mb-4">Perlu diproses</h2>
    <div class="dk-cards mb-8">
        @foreach($pending as $withdrawal)
            <article class="dk-card dk-pad dk-promo">
                <div>
                    <div class="dk-row-between">
                        <p class="dk-sub">{{ $withdrawal->user->name ?? '-' }}</p>
                        <p class="dk-meta">{{ $withdrawal->created_at->format('d M Y') }}</p>
                    </div>
                    <p class="dk-amount">{{ $rp($withdrawal->amount) }}</p>
                </div>
                <div class="dk-copy">
                    <code>{{ $withdrawal->bank_name }} {{ $withdrawal->bank_account }}</code>
                    <button type="button" class="dk-btn dk-btn-outline" data-copy="{{ $withdrawal->bank_account }}"><x-icon name="copy"/><span>Salin</span></button>
                </div>
                <form method="POST" action="{{ route('admin.withdrawals.approve', $withdrawal) }}" enctype="multipart/form-data">
                    @csrf
                    <label for="proof-{{ $withdrawal->id }}" class="dk-label">Bukti transfer <span class="dk-optional">(opsional)</span></label>
                    <input type="file" name="transfer_proof" id="proof-{{ $withdrawal->id }}" accept="image/*" class="w-full dk-input">
                    <button type="submit" class="dk-btn dk-btn-success w-full mt-3"><x-icon name="check"/>Setujui</button>
                </form>
                <details class="dk-fold">
                    <summary class="dk-btn dk-btn-danger w-full">Tolak</summary>
                    <form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal) }}">
                        @csrf
                        <label for="note-{{ $withdrawal->id }}" class="dk-label">Alasan penolakan <span class="dk-optional">(opsional)</span></label>
                        <textarea name="note" id="note-{{ $withdrawal->id }}" rows="2" class="w-full dk-input" placeholder="Terlihat oleh member"></textarea>
                        <button type="submit" class="dk-btn dk-btn-danger w-full mt-3">Tolak penarikan ini</button>
                    </form>
                </details>
            </article>
        @endforeach
    </div>
@endif

<div class="dk-table">
    <div class="dk-card-head"><h2 class="dk-tile-title">Riwayat Penarikan</h2></div>
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Tanggal</th>
                <th class="text-right">Jumlah</th>
                <th>Rekening</th>
                <th>Status</th>
                <th>Bukti Transfer</th>
            </tr>
        </thead>
        <tbody>
            @forelse($done as $withdrawal)
            <tr>
                <td class="dk-lead"><strong>{{ $withdrawal->user->name ?? '-' }}</strong></td>
                <td class="dk-num dk-text">{{ $withdrawal->created_at->format('d M Y') }}</td>
                <td class="dk-num text-right"><strong>{{ $rp($withdrawal->amount) }}</strong></td>
                <td><div class="dk-cell"><span>{{ $withdrawal->bank_account }}</span><small>{{ $withdrawal->bank_name }}</small></div></td>
                <td>
                    <div class="dk-cell">
                        <x-status of="withdrawal" :value="$withdrawal->status"/>
                        @if($withdrawal->note)<small>{{ $withdrawal->note }}</small>@endif
                    </div>
                </td>
                <td>
                    @if($withdrawal->status === 'approved')
                        <div class="dk-row-actions">
                            @if($withdrawal->hasTransferProof())
                                <a href="{{ $withdrawal->transferProofUrl() }}" target="_blank" class="dk-act">Lihat Bukti</a>
                            @endif
                            <form method="POST" action="{{ route('admin.withdrawals.upload-proof', $withdrawal) }}" enctype="multipart/form-data">
                                @csrf
                                <label class="dk-act"><input type="file" name="transfer_proof" accept="image/*" class="sr-only" onchange="this.form.submit()" required><x-icon name="upload"/>{{ $withdrawal->hasTransferProof() ? 'Ganti' : 'Upload bukti' }}</label>
                            </form>
                        </div>
                    @else
                        <span class="dk-text-muted">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dk-empty">{{ $pending->isEmpty() ? 'Belum ada permintaan penarikan.' : 'Belum ada penarikan yang selesai diproses.' }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $withdrawals->links() }}</div>
@endsection
