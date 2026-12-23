@props([
    'tag' => 'div',
    'href' => null,
    'size' => null,
])

@php
    $tag = $href ? 'a' : $tag;
    $isInteractive = (bool) $href;

    $baseClasses = 'bg-white border border-neutral-200 transition-[background-color,border-color] duration-180 motion-ease-smooth-out';
    
    $sizeClasses = match ($size) {
        'sm' => 'p-2.5 sm:p-4 rounded-lg',
        default => 'p-3 sm:p-6 rounded-xl',
    };

    $interactiveClasses = $isInteractive 
        ? 't-learn hover:border-neutral-300 hover:bg-neutral-100/70 active:border-neutral-400'
        : '';

    $classes = trim("$baseClasses $sizeClasses $interactiveClasses");
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>
