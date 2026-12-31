@extends('layouts.dashboard')
@section('title', 'Penarikan Saldo')

@section('content')
@php $verified = (bool) auth()->user()->email_verified_at; @endphp
<div class="dk-head">
    <div>
        <h1>Penarikan Saldo</h1>
        <p>Pindahkan komisi ke rekening Anda, minimal Rp 50.000 per penarikan.</p>
    </div>
</div>

@unless($verified)
    <div class="dk-alert dk-alert-warning dk-row-between">
        <div>
            <p class="font-bold">Email belum terverifikasi</p>
            <p>Untuk keamanan, penarikan komisi hanya bisa dilakukan setelah email Anda terverifikasi.</p>
        </div>
        <a href="{{ route('dashboard.email-verification') }}" class="dk-btn dk-btn-primary dk-btn-sm">Verifikasi Email Sekarang</a>
    </div>
@endunless

<div class="dk-bento">
    <form method="POST" action="{{ route('dashboard.withdrawals.store') }}" class="dk-hero vt-aurora c-4 self-start">
        @csrf
        <div>
            <p class="dk-hero-label">Saldo Tersedia</p>
            <p class="dk-hero-value dk-hero-value--sm">Rp {{ number_format($balance, 0, ',', '.') }}</p>
        </div>
        <div>
            <label for="amount" class="dk-label" style="color: #fff">Jumlah Penarikan</label>
            <input type="number" name="amount" id="amount" min="50000" step="1000" value="{{ old('amount') }}" inputmode="numeric" class="w-full dk-input" placeholder="Min. Rp 50.000" @required($verified) @disabled(! $verified)>
            @error('amount')<p class="dk-err" style="color: #ffb4b8">{{ $message }}</p>@enderror
            <button type="submit" class="vt-btn vt-btn--lime vt-btn--block mt-3" @disabled(! $verified)>{{ $verified ? 'Ajukan Penarikan' : 'Verifikasi Email Dulu' }}</button>
        </div>
    </form>

    <section class="c-8">
        <div class="dk-table">
            <div class="dk-card-head"><h2 class="dk-tile-title">Riwayat Penarikan</h2></div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Bank</th>
                        <th>Status</th>
                        <th>Bukti Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $withdrawal)
                        <tr>
                            <td class="dk-num dk-text">{{ $withdrawal->created_at->format('d M Y') }}</td>
                            <td class="dk-num"><strong>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong></td>
                            <td class="dk-text">{{ $withdrawal->bank_name }}, {{ $withdrawal->bank_account }}</td>
                            <td>
                                <div>
                                    <x-status of="withdrawal" :value="$withdrawal->status"/>
                                    @if($withdrawal->note)<p class="dk-meta mt-1">{{ $withdrawal->note }}</p>@endif
                                </div>
                            </td>
                            <td>
                                @if($withdrawal->hasTransferProof())
                                    <a href="{{ $withdrawal->transferProofUrl() }}" target="_blank" class="dk-act" title="Lihat bukti transfer dari admin">Lihat Bukti</a>
                                @elseif($withdrawal->status === 'approved')
                                    <span class="dk-meta">Menunggu bukti dari admin</span>
                                @else
                                    <span class="dk-text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dk-empty">Belum ada riwayat penarikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $withdrawals->links() }}</div>
    </section>
</div>
@endsection
