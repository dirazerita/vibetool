@extends('layouts.admin')
@section('title', 'Request Software')

@section('content')
<div class="dk-head">
    <div>
        <h1>Request Software dari Member</h1>
        <p>Daftar ide aplikasi/software yang diminta member. Buka detail untuk melihat isi dan mengubah status.</p>
    </div>
    <form method="GET" action="{{ route('admin.software-requests.index') }}" class="flex flex-wrap gap-2">
        @if($currentStatus)
            <input type="hidden" name="status" value="{{ $currentStatus }}">
        @endif
        <input type="search" name="search" value="{{ $search }}" placeholder="Nama, email, atau judul" aria-label="Cari request" class="dk-input" style="width: 250px; max-width: 100%">
        <button type="submit" class="dk-btn dk-btn-outline">Cari</button>
        @if($search)
            <a href="{{ route('admin.software-requests.index', ['status' => $currentStatus]) }}" class="dk-btn dk-btn-outline">Reset</a>
        @endif
    </form>
</div>

<div class="dk-tabs">
    <a href="{{ route('admin.software-requests.index') }}" class="dk-tab {{ ! $currentStatus ? 'is-on' : '' }}">Semua <span class="dk-tab-n">{{ array_sum($statusCounts) }}</span></a>
    @foreach(\App\Models\SoftwareRequest::STATUSES as $statusKey => $statusLabel)
        <a href="{{ route('admin.software-requests.index', ['status' => $statusKey]) }}" class="dk-tab {{ $currentStatus === $statusKey ? 'is-on' : '' }}">{{ $statusLabel }} <span class="dk-tab-n {{ $statusKey === \App\Models\SoftwareRequest::STATUS_PENDING && ($statusCounts[$statusKey] ?? 0) > 0 ? 'dk-tab-n--due' : '' }}">{{ $statusCounts[$statusKey] ?? 0 }}</span></a>
    @endforeach
</div>

<div class="dk-table">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Member</th>
                <th>Judul Aplikasi</th>
                <th>Platform</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
                <tr>
                    <td class="dk-num">
                        <div>{{ $req->created_at->format('d M Y') }}
                            <div class="dk-meta">{{ $req->created_at->format('H:i') }}</div>
                        </div>
                    </td>
                    <td>
                        <div>{{ $req->user->name ?? '-' }}
                            <div class="dk-meta"><x-email :value="$req->user->email ?? ''"/></div>
                        </div>
                    </td>
                    <td style="max-width: 300px">
                        <div><strong>{{ $req->title }}</strong>
                            <div class="dk-meta">{{ \Illuminate\Support\Str::limit($req->purpose, 80) }}</div>
                        </div>
                    </td>
                    <td class="dk-text">{{ \Illuminate\Support\Str::limit(implode(', ', $req->platformLabels()), 40) }}</td>
                    <td><span class="dk-badge dk-badge--{{ $req->statusTone() }}">{{ $req->statusLabel() }}</span></td>
                    <td class="text-right"><a href="{{ route('admin.software-requests.show', $req) }}" class="dk-act">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td class="dk-empty" colspan="6">Belum ada request software dari member.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $requests->links() }}</div>
@endsection
