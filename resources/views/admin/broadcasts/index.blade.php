@extends('layouts.admin')
@section('title', 'Broadcast')

@section('content')
<div class="dk-head">
    <div>
        <h1>Broadcast</h1>
        <p>Kirim pesan ke banyak member sekaligus. Pesan masuk ke chat masing-masing member.</p>
    </div>
    <a href="{{ route('admin.broadcasts.create') }}" class="dk-btn dk-btn-primary"><x-icon name="plus"/>Buat Broadcast</a>
</div>

<div class="dk-grid-3 mb-4">
    @foreach([
        ['megaphone', 'Broadcast Terkirim', $broadcasts->total()],
        ['check', 'Member Aktif', $audienceCounts['active']],
        ['members', 'Semua Member', $audienceCounts['all']],
    ] as [$icon, $label, $value])
        <div class="dk-stat-card {{ $loop->first ? 'dk-stat-card--lime' : '' }}">
            <span class="dk-stat-icon"><x-icon :name="$icon"/></span>
            <div>
                <p class="dk-stat-label">{{ $label }}</p>
                <p class="dk-stat-value">{{ number_format($value, 0, ',', '.') }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Pesan</th>
                <th>Dikirim</th>
                <th>Audiens</th>
                <th>Lampiran</th>
                <th class="text-right">Penerima</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($broadcasts as $broadcast)
            <tr>
                <td class="dk-lead">{{ $broadcast->body ? Str::limit($broadcast->body, 100) : '(hanya lampiran)' }}</td>
                <td class="dk-num dk-text">{{ $broadcast->sent_at?->format('d M Y H:i') ?? '-' }}</td>
                <td><span class="dk-badge">{{ $broadcast->audienceLabel() }}</span></td>
                <td>
                    @if($broadcast->hasAttachment())
                        <a href="{{ route('admin.broadcasts.attachment', $broadcast) }}" class="dk-link">{{ Str::limit($broadcast->attachment_name, 30) }}</a>
                    @else
                        <span class="dk-text-muted">-</span>
                    @endif
                </td>
                <td class="dk-num text-right"><strong>{{ number_format($broadcast->recipients_count, 0, ',', '.') }}</strong></td>
                <td><a href="{{ route('admin.broadcasts.show', $broadcast) }}" class="dk-act">Detail</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dk-empty">Belum ada broadcast.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $broadcasts->links() }}</div>
@endsection
