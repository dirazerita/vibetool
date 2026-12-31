@extends('layouts.admin')
@section('title', 'Komisi Khusus Member')

@section('content')
<div class="dk-head">
    <div>
        <h1>Komisi Khusus Member</h1>
        <p>Tarif untuk member tertentu pada produk tertentu, menggantikan tarif bawaan produk.</p>
    </div>
    <a href="{{ route('admin.member-commissions.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Tambah Komisi Khusus</a>
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Produk</th>
                <th class="text-right">Komisi Affiliator</th>
                <th class="text-right">Bonus Upline</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($memberCommissions as $mc)
            @php
                $product = $mc->product;
                $rates = [
                    [$mc->commission_percent, $product?->commission_percent, $product?->commission_percent_non_owner],
                    [$mc->upline_percent, $product?->upline_percent, $product?->upline_percent_non_owner],
                ];
            @endphp
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell"><strong>{{ $mc->user->name ?? 'Member dihapus' }}</strong><small><x-email :value="$mc->user->email ?? ''"/></small></div>
                </td>
                <td>{{ $product->title ?? 'Produk dihapus' }}</td>
                @foreach($rates as [$custom, $owner, $other])
                <td class="text-right">
                    <div class="dk-cell dk-cell--end">
                        @if($custom !== null)<strong>{{ (float) $custom }}%</strong>@else<span class="dk-text-muted">Ikut bawaan</span>@endif
                        <small>Bawaan {{ (float) $owner }}%, belum beli {{ (float) ($other ?? $owner) }}%</small>
                    </div>
                </td>
                @endforeach
                <td>
                    <div class="dk-row-actions">
                        <a href="{{ route('admin.member-commissions.edit', $mc) }}" class="dk-act">Edit</a>
                        <form method="POST" action="{{ route('admin.member-commissions.destroy', $mc) }}" data-confirm="Hapus komisi khusus ini? Member akan kembali memakai tarif bawaan produk.">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--red">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="dk-empty">Belum ada komisi khusus. Semua member memakai tarif bawaan produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $memberCommissions->links() }}</div>
@endsection
