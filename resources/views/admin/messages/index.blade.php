@extends('layouts.admin')
@section('title', 'Pesan')

@section('content')
<div class="dk-head">
    <div>
        <h1>Pesan Member</h1>
        <p>Daftar percakapan dengan member. Buka untuk membaca dan membalas.</p>
    </div>
    <form method="GET" action="{{ route('admin.messages.index') }}" class="flex flex-wrap gap-2">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama, email, atau WA" aria-label="Cari percakapan" class="dk-input" style="width: 240px; max-width: 100%">
        <button type="submit" class="dk-btn dk-btn-outline">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.messages.index') }}" class="dk-btn dk-btn-outline">Reset</a>
        @endif
    </form>
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Pesan Terakhir</th>
                <th>Waktu</th>
                <th>Belum Dibaca</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($conversations as $c)
                @php $lastAt = $c->last_at ? \Illuminate\Support\Carbon::parse($c->last_at) : null; @endphp
                <tr>
                    <td>
                        <div><strong>{{ $c->name }}</strong>
                            <div class="dk-meta"><x-email :value="$c->email"/></div>
                        </div>
                    </td>
                    <td class="dk-text" style="max-width: 420px">
                        <div>
                            @if($c->last_sender_role === 'admin')Anda: @endif
                            @if($c->last_body){{ \Illuminate\Support\Str::limit($c->last_body, 80) }}@elseif($c->last_attachment_path)Lampiran @else - @endif
                        </div>
                    </td>
                    <td class="dk-num dk-text">{{ $lastAt ? $lastAt->diffForHumans() : '-' }}</td>
                    <td>
                        @if(((int) $c->unread_count) > 0)
                            <span class="dk-badge dk-badge--amber">{{ (int) $c->unread_count }} baru</span>
                        @else
                            <span class="dk-text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-right"><a href="{{ route('admin.messages.show', $c->id) }}" class="dk-act">Buka</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="dk-empty">Belum ada percakapan dari member.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($conversations->hasPages())
    <div class="mt-5">{{ $conversations->links() }}</div>
@endif
@endsection
