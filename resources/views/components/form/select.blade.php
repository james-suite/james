@props([
    'name' => '',
    'hasError' => false,
])

@php
    $baseClasses = 'h-11 w-full border text-sm rounded-xl block py-2.5 px-4 bg-white disabled:shadow-none shadow-xs text-neutral-700 disabled:text-neutral-400 outline-none focus:border-accent focus:ring-3 focus:ring-accent/15 transition-[border-color,box-shadow,color] motion-duration-quick';

    $isError = $hasError || ($name && $errors->has($name));
    $errorClasses = $isError
        ? 'border-red-600 focus:border-red-600 focus:ring-red-600/15'
        : 'border-neutral-200 not-disabled:not-focus:hover:border-neutral-300';

    $classes = $baseClasses . ' ' . $errorClasses;
@endphp

<select @if($name) id="{{ $name }}" name="{{ $name }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</select>
