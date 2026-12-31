@extends('layouts.admin')
@section('title', 'Kelola Kupon')

@section('content')
<div class="dk-head">
    <div>
        <h1>Kelola Kupon</h1>
        <p>Potongan harga untuk member atau produk tertentu.</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Tambah Kupon</a>
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Kupon</th>
                <th>Diskon</th>
                <th>Berlaku untuk</th>
                <th class="text-right">Dipakai</th>
                <th>Berakhir</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($coupons as $coupon)
            @php $expired = $coupon->expired_at && $coupon->expired_at->isPast(); @endphp
            <tr>
                <td class="dk-lead">
                    <div class="dk-cell"><a href="{{ route('admin.coupons.show', $coupon) }}">{{ $coupon->code }}</a><small>{{ $coupon->name }}</small></div>
                </td>
                <td class="dk-num"><strong>{{ $coupon->discount_type === 'percent' ? (float) $coupon->discount_value . '%' : 'Rp ' . number_format($coupon->discount_value, 0, ',', '.') }}</strong></td>
                <td>
                    <div class="dk-cell">
                        <span>{{ $coupon->products_count ? $coupon->products_count . ' produk' : 'Semua produk' }}</span>
                        <small>{{ $coupon->members_count ? $coupon->members_count . ' member' : 'Semua member' }}</small>
                    </div>
                </td>
                <td class="dk-num text-right">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' dari ' . $coupon->max_uses : ' kali' }}</td>
                <td class="dk-num {{ $expired ? 'dk-warn' : 'dk-text' }}">{{ $coupon->expired_at ? $coupon->expired_at->format('d M Y H:i') : 'Tidak terbatas' }}</td>
                <td>
                    @if($expired)
                        <span class="dk-badge dk-badge--amber">Kedaluwarsa</span>
                    @else
                        <span class="dk-badge {{ $coupon->is_active ? 'dk-badge--green' : '' }}">{{ $coupon->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    @endif
                </td>
                <td>
                    <div class="dk-row-actions">
                        <a href="{{ route('admin.coupons.show', $coupon) }}" class="dk-act">Detail</a>
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="dk-act">Edit</a>
                        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" data-confirm="Hapus kupon {{ $coupon->code }}?">
                            @csrf @method('DELETE')
                            <button type="submit" class="dk-act dk-act--red">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="dk-empty">Belum ada kupon.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $coupons->links() }}</div>
@endsection
