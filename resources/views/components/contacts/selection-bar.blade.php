@props([
    'groups' => [],
    'searchModel' => 'search',
    'searchPlaceholder' => 'Buscar pessoa...',
    'toggleAction' => 'toggleAll()',
    'groupChangeAction' => "selectGroup(\$event.target.value); \$event.target.value = ''",
])

<div class="flex flex-col sm:flex-row sm:items-start gap-2 w-full sm:w-auto">
    <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
        <x-button type="button" color="outline" class="h-11 px-4 bg-white shrink-0 flex-1 sm:flex-none sm:w-auto justify-center whitespace-nowrap" @click="{{ $toggleAction }}">
            <x-heroicon-o-check-circle class="size-5 mr-2 shrink-0" />
            <span class="font-medium">Selecionar Todos</span>
        </x-button>

        @isset($actions)
            <div class="flex items-center gap-2 shrink-0 sm:hidden">
                {{ $actions }}
            </div>
        @endisset
    </div>
    
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-1 bg-white p-1 rounded-xl border border-neutral-200 shadow-sm w-full flex-1 transition-all focus-within:border-accent focus-within:ring-2 focus-within:ring-accent/40">
        <div class="relative w-full flex-1 flex items-center">
            <div class="absolute left-3 flex items-center pointer-events-none">
                <x-heroicon-m-magnifying-glass class="h-4 w-4 text-neutral-400" />
            </div>
            <input type="text" id="contacts-selection-search" name="search" aria-label="{{ $searchPlaceholder }}" placeholder="{{ $searchPlaceholder }}"
                   class="w-full pl-9 pr-3 py-1.5 bg-transparent border-0 text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-0"
                   x-model="{{ $searchModel }}">
        </div>
        
        @if(!empty($groups) && count($groups) > 0)
            <div class="hidden sm:block w-px h-6 bg-neutral-200 mx-1"></div>
            
            <select name="group_select" aria-label="Selecionar grupo"
                    class="w-full sm:w-auto border-t border-neutral-100 sm:border-t-0 bg-transparent border-0 py-2 sm:py-1.5 pl-3 pr-8 text-sm text-neutral-600 focus:outline-none focus:ring-0 focus:bg-neutral-100 rounded-md cursor-pointer transition-colors"
                    @change="{{ $groupChangeAction }}">
                <option value="">Selecionar Grupo...</option>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                @endforeach
            </select>
        @endif
    </div>
</div>
