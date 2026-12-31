@extends('layouts.dashboard')
@section('title', 'Template Promo Saya')

@section('content')
<div class="dk-head">
    <div>
        <h1>Template Promo Saya</h1>
        <p>Template promosi untuk produk yang Anda upload. Setelah disetujui admin, template muncul di halaman Promo &amp; Share semua member.</p>
    </div>
    <a href="{{ route('dashboard.promo-templates.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Buat Template Baru</a>
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Produk</th>
                <th>Status</th>
                <th>Media</th>
                <th>Tanggal</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($templates as $t)
                <tr>
                    <td><strong>{{ $t->title }}</strong></td>
                    <td class="dk-text">{{ $t->product->title ?? '-' }}</td>
                    <td>
                        <div>
                            @if($t->approval_status === 'pending')
                                <span class="dk-badge dk-badge--amber">Menunggu Review</span>
                            @elseif($t->approval_status === 'approved')
                                <span class="dk-badge {{ $t->is_active ? 'dk-badge--green' : '' }}">{{ $t->is_active ? 'Disetujui & Aktif' : 'Disetujui (nonaktif)' }}</span>
                            @else
                                <span class="dk-badge dk-badge--red">Ditolak</span>
                                @if($t->rejection_reason)<div class="dk-meta mt-1">Alasan: {{ $t->rejection_reason }}</div>@endif
                            @endif
                        </div>
                    </td>
                    <td class="dk-num dk-text">{{ $t->media_count }} file</td>
                    <td class="dk-num dk-text">{{ $t->created_at->format('d M Y') }}</td>
                    <td class="text-right">
                        <div class="inline-flex gap-1.5">
                            <a href="{{ route('dashboard.promo-templates.edit', $t) }}" class="dk-act">Edit</a>
                            <form method="POST" action="{{ route('dashboard.promo-templates.destroy', $t) }}" onsubmit="return confirm('Hapus template ini? Aksi tidak bisa dibatalkan.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="dk-act dk-act--red">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="dk-empty">Belum ada template promo. <a class="dk-link" href="{{ route('dashboard.promo-templates.create') }}">Buat sekarang</a></td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $templates->links() }}</div>
@endsection
