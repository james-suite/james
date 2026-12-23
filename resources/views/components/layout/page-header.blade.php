@props(['title', 'description' => null, 'action' => null, 'actionText' => null, 'icon' => null, 'mobileBottom' => false])

<div class="mb-4 flex flex-wrap items-center justify-between gap-x-3 gap-y-2 sm:mb-6">
    <div @class(['min-w-0' => true, 'w-full sm:w-auto' => isset($titleSuffix)])>
        <div @class(['flex items-center gap-3' => isset($titleSuffix)])>
            <h2 class="min-w-0 text-2xl font-bold text-neutral-900">{{ $title }}</h2>
            @isset($titleSuffix)
                <div class="flex shrink-0 items-center gap-1">
                    {{ $titleSuffix }}
                </div>
            @endisset
        </div>
        @if($description)
            <p class="mt-0.5 text-sm text-neutral-500 sm:mt-1">{{ $description }}</p>
        @endif
    </div>

    @if($slot->isNotEmpty() || $action)
        <div class="{{ $mobileBottom ? 'hidden md:flex' : 'flex' }} w-full sm:w-auto sm:ms-auto flex-wrap items-center justify-end gap-2 sm:gap-3 [&>:not(.shrink-0)]:flex-1 sm:[&>*]:flex-initial">
            {{ $slot }}
            
            @if ($action)
                <x-button :href="$action">
                    @if ($icon)
                        <x-dynamic-component :component="$icon" class="size-5!" />
                    @endif
                    <span class="whitespace-nowrap">{{ $actionText }}</span>
                </x-button>
            @endif
        </div>
    @endif
</div>
