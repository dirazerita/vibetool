{{-- Alamat email di tabel: boleh pindah baris tepat sebelum @, supaya tidak terpotong di tengah kata. --}}
@props(['value'])
<span>{!! str_replace('@', '<wbr>@', e($value)) !!}</span>
