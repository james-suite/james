<x-layouts.settlements>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <x-breadcrumbs>
            <x-breadcrumbs.item href="{{ route('settlements.index') }}">Acertos</x-breadcrumbs.item>
            <x-breadcrumbs.item>{{ $contact->name }}</x-breadcrumbs.item>
        </x-breadcrumbs>

        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <x-back-button fallback="{{ route('settlements.index') }}" />

            <x-modal.trigger name="share-modal-{{ $contact->id }}">
                <x-button type="button" color="outline" class="bg-white" aria-label="Compartilhar cobrança">
                    <x-heroicon-o-share class="size-4" />
                    <span class="hidden sm:inline">Compartilhar</span>
                </x-button>
            </x-modal.trigger>

            <x-modal
                name="share-modal-{{ $contact->id }}"
                title="Compartilhar Mensagem"
                confirmVariant="none"
                hideFooter="true">
                <x-slot:content>
                    <div class="space-y-4" x-data="{
                        baseText: {{ Js::from($baseMessageText) }},
                        messageText: '',
                        selectedPixKey: '{{ $pixKeys->first() ?? '' }}',
                        whatsappPhone: {{ Js::from($whatsappPhone) }},
                        rebuildMessage() {
                            if (this.selectedPixKey && {{ $netBalance > 0 ? 'true' : 'false' }}) {
                                this.messageText = this.baseText + `Chave PIX: *${this.selectedPixKey}*\n`;
                            } else {
                                this.messageText = this.baseText;
                            }
                        },
                        init() {
                            this.rebuildMessage();
                            this.$watch('selectedPixKey', () => this.rebuildMessage());
                        },
                        openWhatsapp() {
                            const base = this.whatsappPhone
                                ? `https://wa.me/${this.whatsappPhone}`
                                : 'https://wa.me/';
                            window.open(`${base}?text=${encodeURIComponent(this.messageText)}`, '_blank');
                        },
                        async copyText() {
                            try {
                                if (navigator.clipboard && window.isSecureContext) {
                                    await navigator.clipboard.writeText(this.messageText);
                                } else {
                                    const textArea = document.createElement('textarea');
                                    textArea.value = this.messageText;
                                    textArea.style.position = 'absolute';
                                    textArea.style.left = '-999999px';
                                    document.body.prepend(textArea);
                                    textArea.select();
                                    try {
                                        document.execCommand('copy');
                                    } catch (error) {
                                        console.error('Fallback copy failed', error);
                                    } finally {
                                        textArea.remove();
                                    }
                                }
                                window.dispatchEvent(new CustomEvent('toast', {
                                    detail: { type: 'success', message: 'Mensagem copiada!' }
                                }));
                                window.dispatchEvent(new CustomEvent('modal-close', { detail: 'share-modal-{{ $contact->id }}' }));
                            } catch (e) {
                                console.error('Failed to copy text', e);
                            }
                        }
                    }">
                        @if($netBalance > 0)
                            <div>
                                <x-form-select name="pix_key" id="share-contact-pix-{{ $contact->id }}" label="Chave PIX (Opcional)" class="w-full text-sm" x-model="selectedPixKey">
                                    <option value="">Sem chave PIX</option>
                                    @foreach($pixKeys as $key)
                                        <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </x-form-select>
                            </div>
                        @endif

                        <div>
                            <label for="share-contact-message-{{ $contact->id }}" class="block text-sm font-medium text-neutral-700 mb-1">Mensagem</label>
                            <textarea id="share-contact-message-{{ $contact->id }}" rows="6" class="w-full rounded-lg border border-neutral-300 bg-white p-3 text-sm font-mono focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30" x-model="messageText"></textarea>
                        </div>

                        <div class="flex flex-wrap justify-end gap-3 pt-2">
                            <x-button type="button" color="outline" class="w-full sm:w-auto" @click="window.dispatchEvent(new CustomEvent('modal-close', { detail: 'share-modal-{{ $contact->id }}' }))">
                                Fechar
                            </x-button>
                            <x-button type="button" color="outline" class="w-full sm:w-auto" @click="openWhatsapp()">
                                <x-heroicon-o-chat-bubble-oval-left-ellipsis class="size-4 text-green-600" />
                                <span>WhatsApp</span>
                            </x-button>
                            <x-button type="button" class="w-full sm:w-auto" @click="copyText()">
                                <span class="flex items-center gap-1.5"><x-heroicon-o-clipboard-document class="size-4" /> Copiar</span>
                            </x-button>
                        </div>
                    </div>
                </x-slot:content>
            </x-modal>

            @if($isArchived)
                <x-modal.trigger name="unarchive-contact-{{ $contact->id }}">
                    <x-button type="button" color="outline" class="bg-white" aria-label="Desarquivar acertos">
                        <x-heroicon-o-arrow-path class="size-4" />
                        <span class="hidden sm:inline">Desarquivar</span>
                    </x-button>
                </x-modal.trigger>

                <x-modal
                    name="unarchive-contact-{{ $contact->id }}"
                    title="Desarquivar Acertos"
                    message="Este contato voltará a aparecer na lista principal de Acertos."
                    confirmVariant="info">
                    <form action="{{ route('settlements.unarchive') }}" method="POST" class="m-0">
                        @csrf
                        <input type="hidden" name="contact_ids[]" value="{{ $contact->id }}">
                        <x-button type="submit" class="w-full sm:w-auto">
                            Sim, desarquivar
                        </x-button>
                    </form>
                </x-modal>
            @else
                <x-modal.trigger name="archive-contact-{{ $contact->id }}">
                    <x-button type="button" color="outline" class="bg-white" aria-label="Arquivar acertos">
                        <x-heroicon-o-archive-box class="size-4" />
                        <span class="hidden sm:inline">Arquivar</span>
                    </x-button>
                </x-modal.trigger>

                <x-modal
                    name="archive-contact-{{ $contact->id }}"
                    title="Arquivar Acertos"
                    :message="$netBalance != 0
                        ? 'Atenção: ainda existe um saldo de ' . formatCurrency(abs($netBalance)) . ' em aberto com este contato. Deseja arquivar mesmo assim?'
                        : 'Tem certeza que deseja arquivar os acertos com este contato? Ele não aparecerá na lista principal até que seja desarquivado.'"
                    confirmVariant="warning">
                    <form action="{{ route('settlements.archive') }}" method="POST" class="m-0">
                        @csrf
                        <input type="hidden" name="contact_ids[]" value="{{ $contact->id }}">
                        <x-button type="submit" class="w-full sm:w-auto">
                            Sim, arquivar
                        </x-button>
                    </form>
                </x-modal>
            @endif

            @if($settleUrl)
                <x-modal.trigger name="settle-debt-modal-{{ $contact->id }}">
                    <x-button type="button" color="outline" class="bg-white flex-1 sm:flex-initial justify-center">
                        <x-heroicon-o-check-circle class="size-4" />
                        <span class="whitespace-nowrap">Quitar Dívida</span>
                    </x-button>
                </x-modal.trigger>

                <x-modal
                    name="settle-debt-modal-{{ $contact->id }}"
                    title="Quitar Saldo"
                    confirmVariant="none"
                    hideFooter="true">
                    <x-slot:content>
                        <form method="POST" action="{{ route('settlements.store', $contact) }}" class="space-y-4" x-data="{ createTx: true }">
                            @csrf
                            <input type="hidden" name="type" value="{{ $netBalance > 0 ? \App\Enums\SettlementType::TheyPaid->value : \App\Enums\SettlementType::IPaid->value }}">
                            <input type="hidden" name="targetType" value="account">

                            <div class="rounded-lg border border-neutral-200 bg-neutral-50 p-3 text-sm text-neutral-700">
                                {{ $netBalance > 0 ? 'Registrar recebimento de' : 'Registrar pagamento para' }}
                                <strong>{{ $contact->name }}</strong>.
                            </div>

                            <x-form-input name="description" id="settle-description-{{ $contact->id }}" label="Descrição" value="Quitação de saldo" required />

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <x-form-input name="amount" id="settle-amount-{{ $contact->id }}" label="Valor (R$)" :currency="true" :value="number_format(abs($netBalance), 2, '.', '')" required />
                                <x-form-input name="date" id="settle-date-{{ $contact->id }}" label="Data" type="date" :value="now()->format('Y-m-d')" required />
                            </div>

                            @if($accounts->isNotEmpty())
                                <div class="space-y-3 pt-2 border-t border-neutral-100">
                                    <input type="hidden" name="create_transaction" value="0">
                                    <x-switch name="create_transaction" x-model="createTx" label="Lançar em Finanças?" value="1" color="accent" :checked="true" />

                                    <div x-show="createTx" x-transition>
                                        <x-form-select name="financial_account_id" id="settle-account-{{ $contact->id }}" label="Conta" class="w-full" ::disabled="!createTx">
                                            @foreach($accounts as $account)
                                                <option value="{{ $account->id }}" @selected($defaultAccountId == $account->id)>{{ $account->name }}</option>
                                            @endforeach
                                        </x-form-select>
                                    </div>
                                </div>
                            @else
                                <input type="hidden" name="create_transaction" value="0">
                            @endif

                            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-neutral-100">
                                <a href="{{ $settleUrl }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-900 text-center sm:text-left">
                                    Mais opções (anexos, cartão, tags)
                                </a>

                                <div class="flex justify-end gap-2 shrink-0">
                                    <x-button type="button" color="outline" class="whitespace-nowrap shrink-0" @click="window.dispatchEvent(new CustomEvent('modal-close', { detail: 'settle-debt-modal-{{ $contact->id }}' }))">
                                        Cancelar
                                    </x-button>
                                    <x-button type="submit" class="whitespace-nowrap shrink-0">
                                        Confirmar Quitação
                                    </x-button>
                                </div>
                            </div>
                        </form>
                    </x-slot:content>
                </x-modal>
            @endif

            <x-button href="{{ route('settlements.create', $contact) }}" class="{{ $settleUrl ? 'w-full sm:w-auto justify-center' : 'flex-1 sm:flex-initial justify-center' }}">
                <x-heroicon-o-plus class="size-4" />
                <span class="whitespace-nowrap">Novo Acerto</span>
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <!-- Contact Header -->
        <x-card href="{{ route('contacts.show', $contact->id) }}" class="flex items-center gap-4 h-full">
            <x-avatar :model="$contact" size="xl" />
            <div>
                <h1 class="text-2xl font-bold text-neutral-900">{{ $contact->name }}</h1>
                <div class="flex items-center gap-2 text-neutral-500 text-sm mt-1">
                    <span>{{ $contact->relationship_category ?? 'Contato' }}</span>
                    @if($contact->phones && count($contact->phones) > 0)
                        <x-heroicon-m-minus class="size-3 text-neutral-300" />
                        <span class="flex items-center gap-1">
                            <x-heroicon-o-phone class="size-3.5" />
                            {{ collect($contact->phones)->first()['value'] ?? '' }}
                        </span>
                    @endif
                </div>
            </div>
        </x-card>

        <!-- Acertos KPI Card -->
        <x-finance.kpi-card
            title="Saldo Líquido"
            value="{{ formatCurrency(abs($netBalance)) }}"
            icon="heroicon-o-scale"
            :color="$netBalance > 0 ? 'green' : ($netBalance < 0 ? 'red' : 'neutral')"
            :hideIconOnMobile="false"
            class="h-full"
        >
            {{ $netBalance > 0 ? 'Você tem a receber' : ($netBalance < 0 ? 'Você tem a pagar' : 'Tudo quitado') }}
        </x-finance.kpi-card>
    </div>

    <!-- Ledger Table -->
    <h2 class="text-lg font-semibold text-neutral-900 mb-4">Histórico de Acertos</h2>

    <div class="mb-12">
        <x-table>
            <x-table.header class="hidden sm:grid sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)_minmax(0,1.25fr)_minmax(0,1.25fr)_minmax(0,1fr)] sm:pr-12">
                <x-table.column>Data</x-table.column>
                <x-table.column>Descrição</x-table.column>
                <x-table.column>Tipo</x-table.column>
                <x-table.column>Pagamento</x-table.column>
                <x-table.column class="text-right">Valor</x-table.column>
            </x-table.header>

            <x-table.body>
                @forelse($settlements as $settlement)
                    @php
                        $isPayment = $settlement->type->isPayment();
                        $isTheyOwe = $settlement->type === \App\Enums\SettlementType::TheyOwe;
                        $amountColor = $isPayment ? 'text-accent' : ($isTheyOwe ? 'text-emerald-600' : 'text-red-600');
                        $amountPrefix = $isPayment ? '' : ($isTheyOwe ? '+' : '-');
                        $displayDescription = \Illuminate\Support\Str::replaceEnd(' - ' . $contact->name, '', $settlement->description);
                    @endphp

                    <div class="relative border-b border-neutral-100 last:border-0">
                    <x-table.row href="{{ $settlement->settlement_group_id ? route('settlements.groups.show', $settlement->settlement_group_id) : route('settlements.show_item', $settlement) }}" class="hidden sm:grid sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)_minmax(0,1.25fr)_minmax(0,1.25fr)_minmax(0,1fr)] sm:pr-12 items-center border-0">
                        <x-table.cell class="text-neutral-500 whitespace-nowrap">
                            {{ formatShortWithWeekday($settlement->date) }}
                        </x-table.cell>

                        <x-table.cell>
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="min-w-0 flex-1 truncate font-medium text-neutral-700">{{ $displayDescription }}</span>
                                @php
                                    $mediaCount = $settlement->getMedia('attachments')->count();
                                    if ($settlement->group) {
                                        $mediaCount += $settlement->group->getMedia('attachments')->count();
                                    }
                                @endphp
                                <x-media.attachment-indicator :count="$mediaCount" />
                            </div>
                        </x-table.cell>

                        <x-table.cell>
                            <x-badge :color="$settlement->type->color()" class="flex items-center gap-1 w-fit">
                                <x-dynamic-component :component="$settlement->type->icon()" class="size-3.5" />
                                <span>{{ $settlement->type->label() }}</span>
                            </x-badge>
                        </x-table.cell>

                        <x-table.cell class="text-neutral-500 text-sm">
                            @php
                                $transaction = $settlement->financialTransaction ?? $settlement->group?->financialTransaction;
                            @endphp
                            @if($transaction)
                                @if($transaction->invoice)
                                    <div class="flex items-center gap-1.5 truncate text-neutral-600">
                                        <x-heroicon-o-credit-card class="size-4 shrink-0" />
                                        <span class="truncate">{{ $transaction->invoice->creditCard->name }}</span>
                                    </div>
                                @elseif($transaction->account)
                                    <div class="flex items-center gap-1.5 truncate text-neutral-600">
                                        <x-heroicon-o-building-library class="size-4 shrink-0" />
                                        <span class="truncate">{{ $transaction->account->name }}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-1.5 truncate text-neutral-600">
                                        <x-heroicon-o-currency-dollar class="size-4 shrink-0" />
                                        <span class="truncate">Transação</span>
                                    </div>
                                @endif
                            @else
                                <span class="text-neutral-300">-</span>
                            @endif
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
                                        <span class="font-medium text-neutral-900 truncate">{{ $displayDescription }}</span>
                                        @php
                                            $mediaCount = $settlement->getMedia('attachments')->count();
                                            if ($settlement->group) {
                                                $mediaCount += $settlement->group->getMedia('attachments')->count();
                                            }
                                        @endphp
                                        <x-media.attachment-indicator :count="$mediaCount" />
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-neutral-500">
                                        <span class="whitespace-nowrap">{{ formatShortWithWeekday($settlement->date) }}</span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-semibold tabular-nums whitespace-nowrap {{ $amountColor }}">{{ trim($amountPrefix . ' ' . formatCurrency($settlement->amount)) }}</span>
                                    <div class="text-xs text-neutral-500 mt-0.5">{{ $settlement->type->label() }}</div>
                                </div>
                            </div>
                        </x-slot:mobile>
                    </x-table.row>
                    @if(! $settlement->settlement_group_id)
                        <a href="{{ route('settlements.edit', $settlement) }}" class="absolute right-3 top-1/2 hidden size-8 -translate-y-1/2 items-center justify-center rounded-lg text-neutral-400 hover:bg-neutral-200/70 hover:text-neutral-900 transition-colors sm:inline-flex" aria-label="Editar {{ $displayDescription }}">
                            <x-heroicon-o-pencil class="size-4" />
                        </a>
                    @else
                        <a href="{{ route('settlements.groups.show', $settlement->settlement_group_id) }}" class="absolute right-3 top-1/2 hidden size-8 -translate-y-1/2 items-center justify-center rounded-lg text-neutral-400 hover:bg-neutral-200/70 hover:text-neutral-900 transition-colors sm:inline-flex" aria-label="Ver divisão {{ $displayDescription }}">
                            <x-heroicon-o-users class="size-4" />
                        </a>
                    @endif
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state
                            icon="heroicon-o-queue-list"
                            title="Nenhum acerto"
                            description="Você ainda não registrou nenhum acerto com este contato."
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
