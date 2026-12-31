<button {{ $attributes->merge(['type' => 'submit', 'class' => 'vt-btn vt-btn--red']) }}>
    {{ $slot }}
</button>
