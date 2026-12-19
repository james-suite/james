@props([
    'href' => '#',
    'current' => false,
])

<a href="{{ $href }}" {{ $attributes->class([
        // Classes base, sempre aplicadas
        'rounded-lg border min-h-11 lg:min-h-8 gap-3 flex relative items-center w-full text-base lg:text-sm [&>svg]:size-5 lg:[&>svg]:size-4 [&>svg]:shrink-0 [&>svg]:transition-colors px-3 text-start transition-colors motion-duration-quick',
        // Classes para o estado ATIVO
        'bg-white border-neutral-200 text-neutral-900 font-medium [&>svg]:text-accent-ink' => $current,
        // Classes para o estado INATIVO
        'border-transparent text-neutral-600 hover:bg-neutral-800/5 hover:text-neutral-900 active:bg-neutral-800/10 [&>svg]:text-neutral-500 hover:[&>svg]:text-neutral-900' => !$current,
    ]) }}>
    {{ $slot }}
</a>