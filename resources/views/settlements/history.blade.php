<x-layouts.settlements>
    <x-page-header title="Histórico Global">
        @if($hasTrashed)
            <x-button color="outline" href="{{ route('settlements.trashed') }}" class="bg-white text-neutral-500 hover:text-neutral-700" aria-label="Lixeira">
                <x-heroicon-o-trash class="size-4" />
                <span class="hidden sm:inline">Lixeira</span>
            </x-button>
        @endif
    </x-page-header>

    <div>
        <x-table>
            <x-table.header class="hidden sm:grid sm:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)]">
                <x-table.column>Data</x-table.column>
                <x-table.column>Contato</x-table.column>
                <x-table.column>Descrição</x-table.column>
                <x-table.column>Tipo</x-table.column>
                <x-table.column class="text-right">Valor</x-table.column>
            </x-table.header>

            <x-table.body>
                @forelse($settlements as $settlement)
                    @php
                        $isPayment = $settlement->type->isPayment();
                        $isTheyOwe = $settlement->type === \App\Enums\SettlementType::TheyOwe;
                        $amountColor = $isPayment ? 'text-accent' : ($isTheyOwe ? 'text-emerald-600' : 'text-red-600');
                        $amountPrefix = $isPayment ? '' : ($isTheyOwe ? '+' : '-');
                        $attachmentCount = $settlement->media
                            ->where('collection_name', 'attachments')
                            ->count();

                        if ($settlement->group) {
                            $attachmentCount += $settlement->group->media
                                ->where('collection_name', 'attachments')
                                ->count();
                        }

                        $settlementRoute = $settlement->settlement_group_id
                            ? route('settlements.groups.show', $settlement->settlement_group_id)
                            : route('settlements.show_item', $settlement);
                    @endphp

                    <x-table.row href="{{ $settlementRoute }}" class="hidden sm:grid sm:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)]">
                        <x-table.cell class="text-neutral-500 whitespace-nowrap">
                            {{ formatShortWithWeekday($settlement->date) }}
                        </x-table.cell>
                        
                        <x-table.cell>
                            <div class="flex min-w-0 items-center gap-3">
                                <x-avatar :model="$settlement->contact" size="sm" />
                                <span class="min-w-0 truncate font-medium text-neutral-900">{{ $settlement->contact->name }}</span>
                            </div>
                        </x-table.cell>

                        <x-table.cell>
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="min-w-0 flex-1 truncate font-medium text-neutral-700">{{ $settlement->description }}</span>
                                <x-media.attachment-indicator :count="$attachmentCount" />
                            </div>
                        </x-table.cell>

                        <x-table.cell>
                            <x-badge :color="$settlement->type->color()" class="flex items-center gap-1 w-fit">
                                <x-dynamic-component :component="$settlement->type->icon()" class="size-3.5" />
                                <span>{{ $settlement->type->label() }}</span>
                            </x-badge>
                        </x-table.cell>

                        <x-table.cell class="text-right font-semibold tabular-nums whitespace-nowrap {{ $amountColor }}">
                            {{ trim($amountPrefix . ' ' . formatCurrency($settlement->amount)) }}
                        </x-table.cell>

                        <!-- Mobile View -->
                        <x-slot:mobile>
                            <div class="flex justify-between items-start gap-4">
                                <div class="flex flex-col gap-1 min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <x-badge :color="$settlement->type->color()" class="flex items-center shrink-0 w-fit">
                                            <x-dynamic-component :component="$settlement->type->icon()" class="size-3.5" />
                                        </x-badge>
                                        <span class="min-w-0 flex-1 truncate font-medium text-neutral-900">{{ $settlement->description }}</span>
                                        <x-media.attachment-indicator :count="$attachmentCount" />

                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-neutral-500">
                                        <span class="truncate">{{ $settlement->contact->name }}</span>
                                        <x-heroicon-m-minus class="size-3 shrink-0 text-neutral-300" />
                                        <span class="whitespace-nowrap shrink-0">{{ formatShortWithWeekday($settlement->date) }}</span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-semibold tabular-nums whitespace-nowrap {{ $amountColor }}">{{ trim($amountPrefix . ' ' . formatCurrency($settlement->amount)) }}</span>
                                    <div class="text-xs text-neutral-500 mt-0.5">{{ $settlement->type->label() }}</div>
                                </div>
                            </div>
                        </x-slot:mobile>
                    </x-table.row>
                @empty
                    <div class="col-span-full">
                        <x-empty-state 
                            icon="heroicon-o-queue-list" 
                            title="Nenhuma transação" 
                            description="Seu histórico global de acertos aparecerá aqui." 
                        />
                    </div>
                @endforelse
            </x-table.body>
        </x-table>

        <div class="mt-6">
            {{ $settlements->links() }}
        </div>
    </div>
</x-layouts.settlements>
