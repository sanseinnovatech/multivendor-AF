<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-primary mb-3']) }}>
    {{ $slot }}
</button>
