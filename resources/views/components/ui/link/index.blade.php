@props([
    'variant' => 'underline', // 'underline', 'ghost'
    'external' => false,
])

@php
    $baseClasses =
        'font-semibold transition-colors motion-duration-quick text-neutral-700 decoration-neutral-700/30 hover:text-neutral-900 hover:decoration-accent-ink';

    // Classes de variante (com ou sem sublinhado inicial)
    $variantClasses = match ($variant) {
        'ghost' => 'hover:underline underline-offset-4',
        default => 'underline underline-offset-4',
    };

    $finalClasses = implode(' ', [$baseClasses, $variantClasses]);
@endphp

<a {{ $attributes->merge(['class' => $finalClasses]) }}>
    {{ $slot }}
</a>
