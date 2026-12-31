<button {{ $attributes->merge(['type' => 'submit', 'class' => 'vt-btn vt-btn--ink']) }}>
    {{ $slot }}
</button>
