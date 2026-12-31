@props(['href' => null])
<a href="{{ $href ?? route('home') }}" {{ $attributes->merge(['class' => 'vt-brand']) }}>
    <span class="vt-brand-mark"><img src="{{ asset('brand/mark.png') }}" alt="" width="248" height="170"></span>
    <span>VibeTool.Id</span>
</a>
