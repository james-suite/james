@props([
    'action' => '',
    'searchPlaceholder' => 'Buscar...',
    'searchName' => 'search',
    'searchValue' => request('search'),
    'filters' => ['search'],
    'showSearch' => true,
    'showMobileToggle' => true,
    'buttonClass' => 'sm:w-8 h-9 sm:h-8',
    'align' => 'center',
])

@php
    $hasFilters = collect($filters)->contains(fn ($filter) => request()->filled($filter));
    $activeFilterCount = collect($filters)
        ->reject(fn ($filter) => $filter === $searchName)
        ->filter(fn ($filter) => request()->filled($filter))
        ->count();
    $alignClass = match($align) {
        'end' => 'sm:items-end',
        'start' => 'sm:items-start',
        default => 'sm:items-center',
    };
@endphp

<form
    {{ $attributes->merge(['action' => $action, 'method' => 'GET', 'class' => "t-acc min-w-0 max-w-full flex flex-col sm:flex-row sm:flex-wrap sm:gap-y-1 items-stretch {$alignClass} gap-0 sm:gap-1 mb-4 sm:mb-6 bg-white p-1 rounded-xl border border-neutral-200 shadow-sm w-full sm:w-fit transition-all focus-within:border-accent focus-within:ring-2 focus-within:ring-accent/40"]) }}
    x-data="{ loading: false, expanded: @js(!$showMobileToggle), searchQuery: {{ Js::from((string) $searchValue) }} }"
    data-open="{{ $showMobileToggle ? 'false' : 'true' }}"
    x-bind:data-open="expanded"
    @keydown.window="if ($event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes($event.target.tagName) && !$event.target.isContentEditable && $refs.searchInput) { $event.preventDefault(); $refs.searchInput.focus(); }"
    @submit="loading = true"
>
    <!-- Top Bar (Mobile + Desktop) -->
    <div class="flex min-w-0 items-center w-full sm:w-auto sm:shrink-0">
        @if($showSearch)
            <div class="relative min-w-0 flex-1 sm:flex-none sm:w-52 lg:w-60 sm:shrink-0 flex items-center">
                <div class="absolute left-3 flex items-center pointer-events-none">
                    <x-heroicon-m-magnifying-glass class="h-4 w-4 text-neutral-400" />
                </div>
                <input
                    x-ref="searchInput"
                    type="text"
                    name="{{ $searchName }}"
                    aria-label="{{ $searchPlaceholder }}"
                    placeholder="{{ $searchPlaceholder }}"
                    class="w-full pl-9 pr-8 py-2 sm:py-1.5 bg-transparent border-0 text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-0"
                    x-model="searchQuery"
                >
                <button
                    type="button"
                    class="absolute right-2 inline-flex size-6 items-center justify-center rounded-md text-neutral-400 hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer transition-colors"
                    aria-label="Limpar busca"
                    x-show="searchQuery.length > 0"
                    x-cloak
                    @click="searchQuery = ''; $refs.searchInput.focus()"
                >
                    <x-heroicon-m-x-mark class="size-3.5" />
                </button>
            </div>
        @endif

        @if($showMobileToggle && ($slot->isNotEmpty() || $hasFilters))
            <button
                type="button"
                class="sm:hidden inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-neutral-600 hover:bg-neutral-100 focus:outline-none transition-colors"
                :class="{ 'bg-neutral-100 text-neutral-900': expanded }"
                :aria-expanded="expanded.toString()"
                @click="expanded = !expanded"
            >
                <x-heroicon-m-funnel class="size-3.5" aria-hidden="true" />
                <span>Filtros</span>
                @if($activeFilterCount > 0)
                    <span class="flex h-4 min-w-4 items-center justify-center rounded-full bg-accent px-1 text-xxs font-bold leading-none text-neutral-950">
                        {{ $activeFilterCount }}
                    </span>
                @endif
                <x-heroicon-o-chevron-down class="t-acc-chevron size-3.5" aria-hidden="true" />
            </button>
        @endif

        @if($slot->isEmpty() && !$hasFilters)
            <div class="sm:hidden px-1">
                <button type="submit" aria-label="Buscar" class="flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-neutral-200 hover:bg-neutral-50 text-neutral-500 shadow-sm transition-colors">
                    <x-heroicon-m-magnifying-glass class="w-4 h-4" />
                </button>
            </div>
        @endif
    </div>

    <!-- Collapsible Area (Mobile) / Inline Area (Desktop) -->
    <div class="t-acc-panel t-acc-panel--desktop-open">
        <div
            class="t-acc-panel-inner mt-2 flex min-w-0 max-w-full flex-col items-stretch border-t border-neutral-100 pt-2 sm:mt-0 sm:!flex sm:flex-row sm:flex-wrap sm:gap-y-1 sm:border-t-0 sm:pt-0 {{ $alignClass }}"
            :class="{ '!mt-0 !border-t-0 !pt-0': !expanded }"
        >
            @if($slot->isNotEmpty())
                @if($showSearch)
                    <div class="hidden sm:block w-px h-6 bg-neutral-200 mx-1"></div>
                @endif
                {{ $slot }}
            @endif

            @if($hasFilters)
                <div class="hidden sm:block w-px h-6 bg-neutral-200 mx-1"></div>
                <a href="{{ $action }}" class="flex items-center justify-center gap-1 text-xs font-semibold text-neutral-500 hover:text-neutral-900 px-2.5 whitespace-nowrap py-2.5 sm:py-0 border-t sm:border-t-0 border-neutral-100 w-full sm:w-auto mt-1 sm:mt-0 transition-colors">
                    <x-heroicon-m-x-mark class="size-3.5 shrink-0" />
                    <span>Limpar</span>
                </a>
            @endif

            <div class="w-full sm:w-auto mt-1 sm:mt-0 sm:ml-1">
                <button type="submit" aria-label="Buscar/Filtrar" class="flex items-center justify-center gap-2 w-full {{ $buttonClass }} py-2 sm:py-0 rounded-lg bg-neutral-900 text-white max-sm:dark:text-neutral-950 hover:bg-neutral-800 sm:bg-white sm:border sm:border-neutral-200 sm:hover:bg-neutral-50 sm:text-neutral-600 sm:hover:text-neutral-900 shadow-sm transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-accent/50 focus:ring-offset-1">
                    @if($showSearch)
                        <x-heroicon-m-magnifying-glass class="w-4 h-4" />
                    @else
                        <x-heroicon-m-funnel class="w-4 h-4" />
                    @endif
                    <span class="sm:hidden text-sm font-semibold">Aplicar Filtros</span>
                </button>
            </div>
        </div>
    </div>
</form>
