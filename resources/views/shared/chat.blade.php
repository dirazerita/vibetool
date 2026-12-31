{{--
    Percakapan member dan admin.
    $messages  : daftar pesan
    $member    : diisi di panel admin (lawan bicara), null di dashboard member
    $fileRoute : nama route lampiran
    $action    : alamat kirim pesan
    $hint      : contoh isi kolom pesan
    $empty     : teks saat belum ada pesan
--}}
@php $mineRole = $member ? \App\Models\Message::ROLE_ADMIN : \App\Models\Message::ROLE_MEMBER; @endphp
<div class="dk-card dk-chat">
    <div id="chatStream" class="dk-chat-stream">
        @forelse($messages as $msg)
            @php
                $mine = $msg->sender_role === $mineRole;
                $adminName = $msg->sender->name ?? 'Admin';
                $who = $member ? ($mine ? $adminName : $member->name) : ($mine ? 'Anda' : $adminName);
            @endphp
            <div class="dk-msg {{ $mine ? 'dk-msg--me' : '' }}">
                @if($member && $msg->isBroadcast())<span class="dk-badge">Broadcast</span>@endif
                @if($msg->body)<div class="dk-bubble">{{ $msg->body }}</div>@endif
                @if($msg->hasAttachment())
                    @if($msg->isImage())
                        <a href="{{ route($fileRoute, $msg) }}" target="_blank"><img src="{{ route($fileRoute, $msg) }}" alt="{{ $msg->attachment_name }}"></a>
                    @else
                        <a href="{{ route($fileRoute, $msg) }}" class="dk-file"><x-icon name="file"/>{{ $msg->attachment_name }} ({{ $msg->attachmentSizeHuman() }})</a>
                    @endif
                @endif
                <small>{{ $who }}, {{ $msg->created_at->timezone(config('app.timezone'))->format('d M Y H:i') }}</small>
            </div>
        @empty
            <p class="dk-empty">{{ $empty }}</p>
        @endforelse
    </div>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="dk-chat-form">
        @csrf
        @error('body') <p class="dk-err m-0">{{ $message }}</p> @enderror
        @error('attachment') <p class="dk-err m-0">{{ $message }}</p> @enderror
        <textarea name="body" rows="2" class="dk-input w-full" aria-label="Isi pesan" placeholder="{{ $hint }}" maxlength="5000">{{ old('body') }}</textarea>
        <div>
            <label class="dk-btn dk-btn-outline">
                <input type="file" name="attachment" class="sr-only" onchange="document.getElementById('msgAttachmentName').textContent = this.files[0]?.name || ''">
                <x-icon name="file"/>Lampirkan
            </label>
            <span id="msgAttachmentName"></span>
            <button type="submit" class="dk-btn dk-btn-primary">Kirim</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('chatStream').scrollTop = 1e6;
</script>
