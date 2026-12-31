@props(['value'])

<label {{ $attributes->merge(['class' => 'vt-label']) }}>
    {{ $value ?? $slot }}
</label>
