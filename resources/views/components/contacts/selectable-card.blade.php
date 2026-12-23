@props(['contact', 'selectedModel' => 'selectedIds', 'showBalance' => false, 'href' => null])

<x-card size="sm" {{ $attributes->merge(['class' => 'flex items-center gap-2 hover:border-neutral-300 hover:bg-neutral-50/50']) }}
     x-bind:class="{'ring-2 ring-accent border-transparent': {{ $selectedModel }}.includes(String({{ $contact->id }})) || {{ $selectedModel }}.includes({{ $contact->id }}) }">

    <label for="chk_contact_{{ $contact->id }}" class="flex size-11 -ms-2 shrink-0 cursor-pointer items-center justify-center rounded-lg hover:bg-neutral-100" aria-label="Selecionar {{ $contact->name }}">
        <x-form-checkbox name="contact_ids[]" value="{{ $contact->id }}" id="chk_contact_{{ $contact->id }}" x-model="{{ $selectedModel }}" class="m-0!" />
    </label>

    @if($href)
        <a href="{{ $href }}" class="t-learn group/card flex flex-1 min-w-0 items-center gap-3 py-1" aria-label="Ver extrato de {{ $contact->name }}">
            <x-avatar :model="$contact" size="lg" />

            <div class="flex-1 min-w-0 flex flex-col items-start text-left">
                <span class="text-base font-semibold text-neutral-900 truncate w-full group-hover/card:text-brand-700 transition-colors">{{ $contact->name }}</span>

                @if($showBalance)
                    @if($contact->net_balance > 0)
                        <span class="text-sm font-medium text-emerald-600 truncate w-full tabular-nums">Me deve {{ formatCurrency($contact->net_balance) }}</span>
                    @elseif($contact->net_balance < 0)
                        <span class="text-sm font-medium text-red-600 truncate w-full tabular-nums">Devo {{ formatCurrency(abs($contact->net_balance)) }}</span>
                    @else
                        <span class="text-sm text-neutral-500 truncate w-full tabular-nums">{{ formatCurrency(0) }} &mdash; Quite</span>
                    @endif
                @endif
            </div>

            <x-heroicon-o-chevron-right class="t-learn-chevron size-5 shrink-0 text-neutral-400 group-hover/card:text-brand-600 transition-colors" />
        </a>
    @else
        <div class="flex flex-1 min-w-0 items-center gap-3 cursor-pointer"
             @click="document.getElementById('chk_contact_{{ $contact->id }}').click()">
            <x-avatar :model="$contact" size="lg" />

            <div class="flex-1 min-w-0 flex flex-col items-start text-left">
                <span class="text-base font-semibold text-neutral-900 truncate w-full">{{ $contact->name }}</span>

                @if($showBalance)
                    @if($contact->net_balance > 0)
                        <span class="text-sm font-medium text-emerald-600 truncate w-full tabular-nums">Me deve {{ formatCurrency($contact->net_balance) }}</span>
                    @elseif($contact->net_balance < 0)
                        <span class="text-sm font-medium text-red-600 truncate w-full tabular-nums">Devo {{ formatCurrency(abs($contact->net_balance)) }}</span>
                    @else
                        <span class="text-sm text-neutral-500 truncate w-full tabular-nums">{{ formatCurrency(0) }} &mdash; Quite</span>
                    @endif
                @endif
            </div>
        </div>
    @endif

    @if($slot->isNotEmpty())
        {{ $slot }}
    @endif
</x-card>
