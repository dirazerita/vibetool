@extends('layouts.admin')
@section('title', 'Detail Request: ' . $softwareRequest->title)

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('admin.software-requests.index') }}"><x-icon name="back"/>Kembali ke daftar</a>
        <h1>{{ $softwareRequest->title }}</h1>
        <p>Dikirim {{ $softwareRequest->created_at->timezone(config('app.timezone'))->format('d M Y H:i') }}</p>
    </div>
    <span class="dk-badge dk-badge--{{ $softwareRequest->statusTone() }}">{{ $softwareRequest->statusLabel() }}</span>
</div>

<div class="dk-split">
    <div class="dk-stack">
        <div class="dk-card dk-pad dk-detail">
            <div>
                <h2>Apa gunanya?</h2>
                <p>{{ $softwareRequest->purpose }}</p>
            </div>
            <div>
                <h2>Siapa yang akan pakai?</h2>
                <p>{{ $softwareRequest->target_users }}</p>
            </div>
            <div>
                <h2>Masalah yang ingin diselesaikan</h2>
                <p>{{ $softwareRequest->problem_to_solve }}</p>
            </div>
            <div>
                <h2>Fitur penting</h2>
                <p>{{ $softwareRequest->key_features }}</p>
            </div>
            @if($softwareRequest->similar_apps)
                <div>
                    <h2>Aplikasi sejenis yang member tahu</h2>
                    <p>{{ $softwareRequest->similar_apps }}</p>
                </div>
            @endif
            @if($softwareRequest->additional_notes)
                <div>
                    <h2>Catatan tambahan dari member</h2>
                    <p>{{ $softwareRequest->additional_notes }}</p>
                </div>
            @endif
        </div>

        <div class="dk-grid-2">
            <div class="dk-card dk-pad dk-detail">
                <div>
                    <h2>Platform</h2>
                    <div class="dk-tags">
                        @foreach($softwareRequest->platformLabels() as $label)
                            <span class="dk-badge">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
                @if($softwareRequest->hasAttachment())
                    <div>
                        <h2>Lampiran</h2>
                        <a href="{{ route('admin.software-requests.attachment', $softwareRequest) }}" class="dk-file" target="_blank"><x-icon name="file"/>{{ $softwareRequest->attachment_name }} ({{ $softwareRequest->attachmentSizeHuman() }})</a>
                    </div>
                @endif
            </div>
            <div class="dk-card dk-pad dk-detail">
                <div>
                    <h2>Estimasi budget</h2>
                    <p>{{ $softwareRequest->budgetLabel() ?? '-' }}</p>
                </div>
                <div>
                    <h2>Kapan butuh</h2>
                    <p>{{ $softwareRequest->urgencyLabel() ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="dk-stack">
        <div class="dk-card dk-pad">
            <a href="{{ route('admin.members.edit', $softwareRequest->user) }}" class="dk-person">
                <span class="dk-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($softwareRequest->user->name, 0, 1)) }}</span>
                <div>
                    <strong>{{ $softwareRequest->user->name }}</strong>
                    <small>{{ $softwareRequest->user->email }}</small>
                    @if($softwareRequest->user->whatsapp_number)
                        <small>WA: {{ $softwareRequest->user->whatsapp_number }}</small>
                    @endif
                </div>
            </a>
            <a href="{{ route('admin.messages.show', $softwareRequest->user) }}" class="dk-btn dk-btn-outline w-full mt-4"><x-icon name="chat"/>Chat Langsung</a>
        </div>

        <form method="POST" action="{{ route('admin.software-requests.update', $softwareRequest) }}" class="dk-card dk-pad">
            @csrf
            @method('PUT')
            <h2 class="dk-tile-title mb-4">Update Status &amp; Respon</h2>

            <div class="dk-field">
                <label class="dk-label" for="status">Status</label>
                <select id="status" name="status" class="dk-input w-full">
                    @foreach(\App\Models\SoftwareRequest::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $softwareRequest->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field">
                <label class="dk-label" for="admin_response">Respon untuk member</label>
                <p class="dk-hint">Member akan lihat ini di halaman detail request mereka. Kosongkan kalau belum mau balas.</p>
                <textarea id="admin_response" name="admin_response" class="dk-input w-full" rows="4" maxlength="5000" placeholder="Misal: 'Diterima, kami akan kerjakan dalam 2 minggu ke depan.'">{{ old('admin_response', $softwareRequest->admin_response) }}</textarea>
                @error('admin_response') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field">
                <label class="dk-label" for="admin_notes">Catatan internal (admin saja)</label>
                <p class="dk-hint">Hanya admin yang lihat. Untuk koordinasi tim: estimasi waktu, requirement teknis, catatan dev.</p>
                <textarea id="admin_notes" name="admin_notes" class="dk-input w-full" rows="4" maxlength="10000" placeholder="Catatan internal...">{{ old('admin_notes', $softwareRequest->admin_notes) }}</textarea>
                @error('admin_notes') <p class="dk-err">{{ $message }}</p> @enderror
            </div>

            <div class="dk-field">
                <label class="dk-label" for="product_id">Link ke Produk <span class="dk-optional">(opsional)</span></label>
                <p class="dk-hint">Kalau request ini sudah jadi produk, pilih produknya. Member akan lihat tombol "Lihat Produk".</p>
                <select id="product_id" name="product_id" class="dk-input w-full">
                    <option value="">Tidak ada</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id', $softwareRequest->product_id) == $product->id)>{{ $product->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="dk-btn dk-btn-primary w-full mt-5">Simpan Perubahan</button>
        </form>

        <form method="POST" action="{{ route('admin.software-requests.destroy', $softwareRequest) }}" onsubmit="return confirm('Yakin hapus request ini? Tidak bisa di-undo.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="dk-btn dk-btn-danger w-full">Hapus Request</button>
        </form>
    </div>
</div>
@endsection
