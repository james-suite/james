@props([
    'name',
    'label' => '',
    'value' => '',
    'placeholder' => '',
    'rows' => 6,
])

@php
    $baseClasses = 'w-full border border-neutral-200 appearance-none text-sm rounded-xl block py-2.5 px-4 bg-white disabled:shadow-none shadow-xs text-neutral-700 disabled:text-neutral-400 placeholder-neutral-400 disabled:placeholder-neutral-400/70 outline-none focus:border-accent focus:ring-3 focus:ring-accent/15 transition-[border-color,box-shadow,color] motion-duration-quick';
    $errorClasses = $errors->has($name) ? 'border-red-600 focus:border-red-600 focus:ring-red-600/15' : '';
@endphp

<x-card {{ $attributes->merge(['class' => 'mb-4 p-6']) }}>
    @if($label)
        <h3 class="text-xs font-bold text-neutral-400 uppercase tracking-widest mb-6">{{ $label }}</h3>
    @endif

    <div class="grid w-full items-center gap-1.5"
        x-data="{
            mde: null,
            async initEditor() {
                const EasyMDE = await window.loadEasyMDE();
                this.mde = new EasyMDE({ element: this.$refs.editor, forceSync: true, status: false, spellChecker: false });
            },
        }"
        x-init="initEditor()">
        <textarea
            x-ref="editor"
            id="{{ $name }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            class="{{ $baseClasses }} {{ $errorClasses }}">{{ $value }}</textarea>
        <x-error name="{{ $name }}" />
    </div>
</x-card>
