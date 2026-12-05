@props([
    'index',
    'item',
    'type' => 'expense', // 'expense', 'income', 'net'
    'showBar' => true,
    'filterable' => false,
])

@php
    $value = $item['value'] ?? 0;
    
    if ($type === 'expense') {
        $valueStr = '- ' . formatCurrency($value);
        $valueColor = 'text-red-600';
    } elseif ($type === 'income') {
        $valueStr = '+ ' . formatCurrency($value);
        $valueColor = 'text-green-600';
    } else { // net
        if ($value >= 0) {
            $valueStr = '+ ' . formatCurrency($value);
            $valueColor = 'text-green-600';
        } else {
            $valueStr = '- ' . formatCurrency(abs($value));
            $valueColor = 'text-red-600';
        }
    }
    
    $color = $item['color'] ?? '#9ca3af';
    $icon = $item['icon'] ?? 'heroicon-o-tag';
    $name = $item['name'] ?? 'Sem Categoria';
    $wrapperClasses = 'flex items-center gap-2.5 py-1 px-2 -mx-2 rounded-lg transition-colors';

    if ($filterable) {
        $wrapperClasses .= ' w-full cursor-pointer text-left hover:bg-neutral-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/40';
    }
@endphp

@if($filterable)
    <button type="button" class="{{ $wrapperClasses }}" @click="filterByTag({{ $item['id'] ?? 0 }})">
@else
    <div class="{{ $wrapperClasses }}">
@endif
    <div class="shrink-0 w-5 h-5 rounded flex items-center justify-center text-xs font-bold"
         style="background-color: {{ $color }}20; color: {{ $color }}">
        {{ $index }}
    </div>
    <div class="flex-1 min-w-0">
        <div class="flex justify-between items-center gap-2 {{ $showBar ? 'mb-1' : '' }}">
            <div class="flex items-center gap-1.5 min-w-0">
                <x-dynamic-component :component="$icon" class="size-3.5 shrink-0" style="color: {{ $color }}" />
                <span class="font-semibold text-neutral-900 text-xs sm:text-sm truncate">{{ $name }}</span>
                @if($showBar && isset($item['percentage']))
                    <span class="text-xs text-neutral-500 shrink-0">{{ $item['percentage'] }}%</span>
                @endif
            </div>
            <span class="font-bold text-xs sm:text-sm tabular-nums {{ $valueColor }} shrink-0">{{ $valueStr }}</span>
        </div>

        @if($showBar && isset($item['percentage']))
            <div class="w-full bg-neutral-100 rounded-full h-1.5 overflow-hidden" x-data="{ width: 0 }" x-init="setTimeout(() => width = {{ $item['percentage'] }}, 100)">
                <div class="h-full rounded-full transition-all duration-1000 ease-out" 
                     :style="`width: ${width}%; background-color: {{ $color }}`"></div>
            </div>
        @endif
    </div>
@if($filterable)
    </button>
@else
    </div>
@endif
