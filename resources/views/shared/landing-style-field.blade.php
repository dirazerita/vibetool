{{-- Satu pengaturan tampilan landing page. $name, $label, $default, $options (daftar pilihan; null = warna). --}}
@php $value = old($name, $lp->{$name} ?? $default); @endphp
<div>
    <label for="{{ $name }}" class="dk-label">{{ $label }}</label>
    @if($options)
        <select name="{{ $name }}" id="{{ $name }}" class="w-full dk-input">
            @foreach($options as $option)<option value="{{ $option }}" @selected($value === $option)>{{ $option }}</option>@endforeach
        </select>
    @else
        <input type="color" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" class="w-full dk-input">
    @endif
</div>
