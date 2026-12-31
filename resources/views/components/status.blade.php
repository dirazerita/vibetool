{{--
    Label status dengan kata dan warna yang sama di seluruh dashboard.
    <x-status :value="$order->status" />   of: order (bawaan), withdrawal, commission, commission-type, approval
--}}
@props(['value', 'of' => 'order'])
@php
    [$text, $tone] = [
        'order' => [
            'paid' => ['Lunas', 'green'],
            'pending' => ['Menunggu', 'amber'],
            'expired' => ['Kedaluwarsa', 'red'],
            'failed' => ['Gagal', 'red'],
            'cancelled' => ['Dibatalkan', 'red'],
        ],
        'withdrawal' => [
            'approved' => ['Berhasil', 'green'],
            'pending' => ['Menunggu', 'amber'],
            'rejected' => ['Ditolak', 'red'],
        ],
        'commission' => [
            'approved' => ['Disetujui', 'green'],
            'pending' => ['Menunggu', 'amber'],
            'paid' => ['Dibayar', 'blue'],
        ],
        'approval' => [
            'approved' => ['Disetujui', 'green'],
            'pending' => ['Menunggu', 'amber'],
            'rejected' => ['Ditolak', 'red'],
        ],
        'commission-type' => [
            'direct' => ['Komisi Langsung', 'green'],
            'upline' => ['Bonus Upline', 'blue'],
            'creator' => ['Sebagai Pembuat', 'violet'],
        ],
    ][$of][$value] ?? [ucfirst((string) $value), ''];
@endphp
<span {{ $attributes->class(['dk-badge', 'dk-badge--' . $tone => $tone]) }}>{{ $text }}</span>
