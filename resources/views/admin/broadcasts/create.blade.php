@extends('layouts.admin')
@section('title', 'Buat Broadcast')

@section('content')
<div class="dk-head">
    <div>
        <a href="{{ route('admin.broadcasts.index') }}" class="dk-back"><x-icon name="back"/>Broadcast</a>
        <h1>Buat Broadcast</h1>
        <p>Pesan masuk ke chat setiap member yang dipilih.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.broadcasts.store') }}" enctype="multipart/form-data" class="dk-split"
      x-data="{ scope: @js(old('audience_scope', 'active')), counts: @js($audienceCounts) }"
      :data-confirm="'Kirim broadcast ke ' + counts[scope] + ' member?'">
    @csrf
    <section class="dk-card dk-pad">
        <div class="dk-field">
            <label for="body" class="dk-label">Isi pesan</label>
            <textarea name="body" id="body" rows="10" class="w-full dk-input" placeholder="Tulis pesan broadcast..." maxlength="5000">{{ old('body') }}</textarea>
            @error('body') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
        <div class="dk-field">
            <label for="attachment" class="dk-label">Lampiran <span class="dk-optional">(opsional)</span></label>
            <input type="file" name="attachment" id="attachment" class="w-full dk-input" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.csv,.txt">
            <p class="dk-hint">Maks 5 MB. Gambar, PDF, Office, ZIP, CSV, atau TXT.</p>
            @error('attachment') <p class="dk-err">{{ $message }}</p> @enderror
        </div>
    </section>

    <section class="dk-card dk-pad dk-sticky" role="group" aria-labelledby="audience-label">
        <h2 class="dk-tile-title mb-4" id="audience-label">Kirim ke</h2>
        <div class="dk-options" style="grid-template-columns: minmax(0, 1fr)">
            @foreach(['active' => ['Member aktif', ''], 'all' => ['Semua member', ', termasuk yang belum diaktifkan']] as $value => [$label, $note])
                <label class="dk-option">
                    <input type="radio" name="audience_scope" value="{{ $value }}" x-model="scope">
                    <span>{{ $label }}<small>{{ number_format($audienceCounts[$value], 0, ',', '.') }} member{{ $note }}</small></span>
                </label>
            @endforeach
        </div>
        @error('audience_scope') <p class="dk-err">{{ $message }}</p> @enderror
        <div class="flex flex-wrap gap-2 mt-6">
            <button type="submit" class="dk-btn dk-btn-primary flex-1" :disabled="!counts[scope]"><x-icon name="megaphone"/>Kirim Broadcast</button>
            <a href="{{ route('admin.broadcasts.index') }}" class="dk-btn dk-btn-outline">Batal</a>
        </div>
    </section>
</form>
@endsection
