@if($delivery->result === 'success')
    <span class="dk-badge dk-badge--green">Berhasil ({{ $delivery->status_code }})</span>
@else
    <span class="dk-badge dk-badge--red">Gagal{{ $delivery->status_code ? ' (' . $delivery->status_code . ')' : '' }}</span>
@endif
