@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'vt-alert vt-alert-success']) }}>
        {{ $status }}
    </div>
@endif
