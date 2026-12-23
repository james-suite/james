<x-layouts.settlements>
    <div x-data="{
        search: '',
        balanceFilter: 'all',
        limit: 102,
        contacts: {{ Js::from($contactOptions) }},
        selectedIds: [],
        visibleMap: {},
        hasMorePages: false,
        isEmpty: false,
        hasReceivable: false,
        userPixKey: '{{ $pixKeys->first() ?? '' }}',
        selectedPixKey: '{{ $pixKeys->first() ?? '' }}',
        generatedText: '',
        quickContactId: {{ Js::from((string) ($contactOptions->first()['id'] ?? '')) }},
        quickType: 'they_owe',
        quickDescription: '',
        quickAmount: '',
        quickDate: '{{ now()->format('Y-m-d') }}',
        get quickStoreUrl() {
            return this.quickContactId
                ? '{{ route('settlements.store', ['contact' => '__CONTACT__']) }}'.replace('__CONTACT__', this.quickContactId)
                : '#';
        },
        formatCurrencyJS(value) {
            return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
        },
        toggleBalanceFilter(filter) {
            this.balanceFilter = this.balanceFilter === filter ? 'all' : filter;
        },
        filteredContacts() {
            const searchLower = this.search.toLowerCase();
            return this.contacts.filter(c => {
                if (!c.name.toLowerCase().includes(searchLower)) return false;
                if (this.balanceFilter === 'receive') return c.net_balance > 0;
                if (this.balanceFilter === 'pay') return c.net_balance < 0;
                return true;
            });
        },
        generateGroupText() {
            const selectedContacts = this.contacts.filter(c => this.selectedIds.includes(String(c.id)));
            const meDeve = selectedContacts.filter(item => item.net_balance > 0).sort((a, b) => b.net_balance - a.net_balance);
            const euDevo = selectedContacts.filter(item => item.net_balance < 0).sort((a, b) => a.net_balance - b.net_balance);
            const zerados = selectedContacts.filter(item => item.net_balance === 0).sort((a, b) => a.name.localeCompare(b.name));

            this.hasReceivable = meDeve.length > 0;

            const aReceber = meDeve.map(item => `- ${item.name}: ${this.formatCurrencyJS(Math.abs(item.net_balance))}`);
            const aPagar = euDevo.map(item => `- ${item.name}: ${this.formatCurrencyJS(Math.abs(item.net_balance))}`);
            const quites = zerados.map(item => `- ${item.name}`);

            const parts = [];
            if (aReceber.length > 0) parts.push(`*Me Deve:*\n${aReceber.join('\n')}`);
            if (aPagar.length > 0) parts.push(`*Eu Devo:*\n${aPagar.join('\n')}`);
            if (quites.length > 0) parts.push(`*Tudo Certo:*\n${quites.join('\n')}`);

            let text = parts.join('\n\n');
            if (this.hasReceivable && this.selectedPixKey) {
                text += `\n\nChave PIX: *${this.selectedPixKey}*`;
            }

            this.generatedText = text;
        },
        openShareModal() {
            this.generateGroupText();
            window.dispatchEvent(new CustomEvent('modal-open', { detail: 'share-modal' }));
        },
        async executeCopy() {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(this.generatedText);
                } else {
                    const textArea = document.createElement('textarea');
                    textArea.value = this.generatedText;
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
                window.dispatchEvent(new CustomEvent('modal-close', { detail: 'share-modal' }));
            } catch (e) {
                console.error('Failed to copy text', e);
            }
        },
        init() {
            this.updateVisibility();
            this.$watch('search', () => {
                this.limit = 102;
                this.updateVisibility();
            });
            this.$watch('balanceFilter', () => {
                this.limit = 102;
                this.updateVisibility();
            });
            this.$watch('selectedIds', () => {
                this.updateVisibility();
            });
            this.$watch('limit', () => {
                this.updateVisibility();
            });
            this.$watch('selectedPixKey', () => {
                this.generateGroupText();
            });
        },
        updateVisibility() {
            const map = {};
            let currentLimit = this.limit;
            const filtered = this.filteredContacts();

            if (this.selectedIds.length > 0) {
                for (let i = 0; i < filtered.length; i++) {
                    if (this.selectedIds.includes(String(filtered[i].id)) && i >= currentLimit) {
                        currentLimit = i + 1;
                    }
                }
            }

            if (currentLimit % 3 !== 0) currentLimit += 3 - (currentLimit % 3);

            for (let i = 0; i < filtered.length; i++) {
                if (i < currentLimit) {
                    map[filtered[i].id] = true;
                }
            }

            this.visibleMap = map;
            this.hasMorePages = filtered.length > currentLimit;
            this.isEmpty = filtered.length === 0;
        },
        loadMore() {
            this.limit += 102;
        },
        selectGroup(groupId) {
            if (!groupId) return;
            this.limit = 102;
            const id = Number(groupId);
            const groupContacts = this.filteredContacts().filter(c => c.group_ids.includes(id));

            groupContacts.forEach(c => {
                const strId = String(c.id);
                if (!this.selectedIds.includes(strId)) {
                    this.selectedIds.push(strId);
                }
            });
        },
        toggleAll() {
            const filtered = this.filteredContacts();
            if (this.selectedIds.length === filtered.length && filtered.length > 0) {
                this.selectedIds = [];
            } else {
                this.selectedIds = filtered.map(c => String(c.id));
            }
        },
        archiveSelected() {
            if (this.selectedIds.length === 0) return;
            const form = document.getElementById('archive-form');
            form.querySelectorAll('.dynamic-input').forEach(e => e.remove());
            this.selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'contact_ids[]';
                input.value = id;
                input.className = 'dynamic-input';
                form.appendChild(input);
            });
            form.submit();
        },
        unarchiveSelected() {
            if (this.selectedIds.length === 0) return;
            const form = document.getElementById('unarchive-form');
            form.querySelectorAll('.dynamic-input').forEach(e => e.remove());
            this.selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'contact_ids[]';
                input.value = id;
                input.className = 'dynamic-input';
                form.appendChild(input);
            });
            form.submit();
        }
    }">
        <x-page-header title="Acertos">
            <x-button color="outline" :href="route('settlements.groups.create')" class="bg-white flex-1 sm:flex-initial justify-center">
                <x-heroicon-o-chart-pie class="size-4" />
                <span class="whitespace-nowrap">Dividir Conta</span>
            </x-button>

            @if($contacts->isNotEmpty() && ! $showArchived)
                <x-button type="button" class="flex-1 sm:flex-initial justify-center" @click="window.dispatchEvent(new CustomEvent('modal-open', { detail: 'quick-settlement-modal' }))">
                    <x-heroicon-o-plus class="size-4" />
                    <span class="whitespace-nowrap">Novo Acerto</span>
                </x-button>
            @endif
        </x-page-header>

        <div class="mb-4 sm:mb-6 grid grid-cols-2 md:grid-cols-3 gap-2 sm:gap-4">
            <button type="button" class="text-left rounded-xl cursor-pointer transition-all" :class="balanceFilter === 'receive' ? 'ring-2 ring-accent' : ''" @click="toggleBalanceFilter('receive')">
                <x-finance.kpi-card
                    title="A Receber"
                    :value="formatCurrency($toReceive)"
                    icon="heroicon-o-arrow-trending-up"
                    color="green"
                    :hide-icon-on-mobile="true"
                >
                    <span x-text="balanceFilter === 'receive' ? 'Filtro ativo (clique p/ limpar)' : 'Clique para filtrar'"></span>
                </x-finance.kpi-card>
            </button>

            <button type="button" class="text-left rounded-xl cursor-pointer transition-all" :class="balanceFilter === 'pay' ? 'ring-2 ring-accent' : ''" @click="toggleBalanceFilter('pay')">
                <x-finance.kpi-card
                    title="A Pagar"
                    :value="formatCurrency($toPay)"
                    icon="heroicon-o-arrow-trending-down"
                    color="red"
                    :hide-icon-on-mobile="true"
                >
                    <span x-text="balanceFilter === 'pay' ? 'Filtro ativo (clique p/ limpar)' : 'Clique para filtrar'"></span>
                </x-finance.kpi-card>
            </button>

            <x-finance.kpi-card
                title="Líquido"
                :value="formatCurrency($netBalance)"
                icon="heroicon-o-scale"
                :color="$netBalance == 0 ? 'neutral' : ($netBalance > 0 ? 'green' : 'red')"
                :hide-icon-on-mobile="false"
                class="col-span-2 md:col-span-1"
            >
                {{ $netBalance > 0 ? 'Você tem a receber no geral' : ($netBalance < 0 ? 'Você tem a pagar no geral' : 'Tudo quitado') }}
            </x-finance.kpi-card>
        </div>

        @if($contacts->isNotEmpty() || $showArchived || $hasArchived)
            <div class="flex flex-col sm:flex-row justify-between items-start mb-4 sm:mb-6 gap-2 sm:gap-3">
                @if($contacts->isNotEmpty())
                    <x-contacts.selection-bar :groups="$groups">
                        @if($showArchived)
                            <x-slot:actions>
                                <x-button color="outline" href="{{ route('settlements.index') }}" class="h-11 px-3 bg-white whitespace-nowrap">
                                    <x-heroicon-o-arrow-left class="size-4" />
                                    <span>Ativos</span>
                                </x-button>
                            </x-slot:actions>
                        @elseif($hasArchived)
                            <x-slot:actions>
                                <x-button color="outline" href="{{ route('settlements.index', ['archived' => 1]) }}" class="h-11 px-3 bg-white text-neutral-600 whitespace-nowrap">
                                    <x-heroicon-o-archive-box class="size-4" />
                                    <span>Arquivados</span>
                                </x-button>
                            </x-slot:actions>
                        @endif
                    </x-contacts.selection-bar>
                @else
                    <div></div>
                @endif

                <div class="{{ $contacts->isNotEmpty() ? 'hidden sm:flex' : 'flex' }} items-center gap-2 w-full sm:w-auto justify-end">
                    @if($showArchived)
                        <x-button color="outline" href="{{ route('settlements.index') }}" class="bg-white">
                            <x-heroicon-o-arrow-left class="size-4" />
                            Voltar aos Ativos
                        </x-button>
                    @elseif($hasArchived)
                        <x-button color="outline" href="{{ route('settlements.index', ['archived' => 1]) }}" class="bg-white text-neutral-600">
                            <x-heroicon-o-archive-box class="size-4" />
                            Ver Arquivados
                        </x-button>
                    @endif
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-3 transition-all duration-300">
            @foreach($contacts as $contact)
                <x-contacts.selectable-card
                    :contact="$contact"
                    :href="route('settlements.contact.show', $contact)"
                    selected-model="selectedIds"
                    :show-balance="true"
                    x-show="visibleMap[{{ $contact->id }}]"
                />
            @endforeach

            <div class="col-span-full" x-show="isEmpty" x-cloak>
                @if($showArchived)
                    <x-empty-state
                        icon="heroicon-o-users"
                        message="Nenhum contato arquivado encontrado."
                    />
                @else
                    <x-empty-state
                        icon="heroicon-o-users"
                        message="Nenhum contato encontrado."
                        action-text="Novo Contato"
                        :action-route="route('contacts.create')"
                    />
                @endif
            </div>

            <div class="col-span-full flex justify-center mt-4" x-show="hasMorePages" x-cloak>
                <x-button type="button" color="outline" class="bg-white" @click="loadMore()">
                    <x-heroicon-o-arrow-down class="size-4" />
                    Carregar Mais
                </x-button>
            </div>
        </div>

        <!-- Active Bar -->
        <template x-teleport="body">
            <div
                class="fixed inset-x-3 bottom-20 z-20 mx-auto grid max-w-2xl grid-cols-[auto_1fr_auto] items-center gap-3 rounded-xl border border-neutral-200 bg-white p-4 shadow-lg sm:inset-x-6 sm:gap-6 lg:bottom-3 lg:left-72 lg:right-8"
                style="display: none;"
                data-selection-action-bar
                role="toolbar"
                aria-label="Ações da seleção"
                x-show="selectedIds.length > 0"
                x-transition:enter="transition motion-ease-smooth-out motion-duration-slow"
                x-transition:enter-start="opacity-0 translate-y-10"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition motion-ease-smooth-out motion-duration-medium"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-10">

                <div class="flex items-center gap-1 whitespace-nowrap justify-self-start text-sm font-medium text-neutral-700">
                    <span x-text="selectedIds.length"></span>
                    <span>
                        selecionado<span x-show="selectedIds.length !== 1">s</span>
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 justify-self-end">
                    @if($showArchived)
                        <x-modal.trigger name="bulk-unarchive">
                            <x-button type="button" aria-label="Desarquivar selecionados">
                                <x-heroicon-o-arrow-path class="size-4" />
                                <span class="hidden sm:inline">Desarquivar</span>
                            </x-button>
                        </x-modal.trigger>
                    @else
                        <x-button type="button" aria-label="Compartilhar selecionados" @click="openShareModal()">
                            <x-heroicon-o-share class="size-4" />
                            <span class="hidden sm:inline">Compartilhar</span>
                        </x-button>
                        <x-button type="button" aria-label="Dividir conta com selecionados" @click="window.location = '{{ route('settlements.groups.create') }}?contacts=' + selectedIds.join(',')">
                            <x-heroicon-o-chart-pie class="size-4" />
                            <span class="hidden sm:inline">Dividir Conta</span>
                        </x-button>
                        <x-modal.trigger name="bulk-archive">
                            <x-button type="button" aria-label="Arquivar selecionados">
                                <x-heroicon-o-archive-box class="size-4" />
                                <span class="hidden sm:inline">Arquivar</span>
                            </x-button>
                        </x-modal.trigger>
                    @endif
                </div>

                <x-tooltip text="Limpar seleção" id="clear-selection-tooltip" class="justify-self-end">
                    <button type="button" class="inline-flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-xl text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-900" aria-label="Limpar seleção" aria-describedby="clear-selection-tooltip" @click="selectedIds = []">
                        <x-heroicon-o-x-mark class="size-5" />
                    </button>
                </x-tooltip>
            </div>
        </template>

        @if($contacts->isNotEmpty() && ! $showArchived)
            <x-modal
                name="quick-settlement-modal"
                title="Novo Acerto Rápido"
                confirmVariant="none"
                hideFooter="true">
                <x-slot:content>
                    <form method="POST" class="space-y-4" :action="quickStoreUrl">
                        @csrf
                        <input type="hidden" name="create_transaction" value="0">

                        <div>
                            <x-form-select name="contact_id" id="quick-settlement-contact" label="Contato" class="w-full" x-model="quickContactId" required>
                                @foreach($contactOptions as $option)
                                    <option value="{{ $option['id'] }}">{{ $option['name'] }}</option>
                                @endforeach
                            </x-form-select>
                        </div>

                        <div>
                            <x-form-select name="type" id="quick-settlement-type" label="Tipo do Acerto" class="w-full" x-model="quickType" required>
                                @foreach(\App\Enums\SettlementType::cases() as $stype)
                                    <option value="{{ $stype->value }}">{{ $stype->label() }}</option>
                                @endforeach
                            </x-form-select>
                        </div>

                        <x-form-input name="description" id="quick-settlement-description" label="Descrição" placeholder="Ex: Almoço de sexta, Uber..." required x-model="quickDescription" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-form-input name="amount" id="quick-settlement-amount" label="Valor (R$)" :currency="true" placeholder="0,00" required x-model="quickAmount" />
                            <x-form-input name="date" id="quick-settlement-date" label="Data" type="date" required x-model="quickDate" />
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-neutral-100">
                            <a class="text-sm font-medium text-neutral-500 hover:text-neutral-900 text-center sm:text-left" :href="quickContactId ? '{{ route('settlements.create', ['contact' => '__CONTACT__']) }}'.replace('__CONTACT__', quickContactId) : '#'">
                                Mais opções (conta, cartão, anexos)
                            </a>

                            <div class="flex justify-end gap-2 shrink-0">
                                <x-button type="button" color="outline" class="whitespace-nowrap shrink-0" @click="window.dispatchEvent(new CustomEvent('modal-close', { detail: 'quick-settlement-modal' }))">
                                    Cancelar
                                </x-button>
                                <x-button type="submit" class="whitespace-nowrap shrink-0">
                                    Salvar Acerto
                                </x-button>
                            </div>
                        </div>
                    </form>
                </x-slot:content>
            </x-modal>
        @endif

        <x-modal
            name="bulk-archive"
            title="Arquivar Acertos"
            message="Tem certeza que deseja arquivar os acertos dos contatos selecionados? Eles não aparecerão na lista principal até que sejam desarquivados."
            confirmVariant="warning">
            <x-button type="button" class="w-full sm:w-auto" @click="archiveSelected()">
                Sim, arquivar
            </x-button>
        </x-modal>

        <x-modal
            name="bulk-unarchive"
            title="Desarquivar Acertos"
            message="Tem certeza que deseja desarquivar os acertos dos contatos selecionados? Eles voltarão a aparecer na lista principal."
            confirmVariant="info">
            <x-button type="button" class="w-full sm:w-auto" @click="unarchiveSelected()">
                Sim, desarquivar
            </x-button>
        </x-modal>

        <x-modal
            name="share-modal"
            title="Compartilhar Mensagem"
            confirmVariant="none"
            hideFooter="true">
            <x-slot:content>
                <div class="space-y-4">
                    <div x-show="hasReceivable">
                        <x-form-select name="pix_key" id="share-group-pix" label="Chave PIX (Opcional)" class="w-full text-sm" x-model="selectedPixKey">
                            <option value="">Sem chave PIX</option>
                            @foreach($pixKeys as $key)
                                <option value="{{ $key }}">{{ $key }}</option>
                            @endforeach
                        </x-form-select>
                    </div>

                    <div>
                        <label for="share-group-message" class="block text-sm font-medium text-neutral-700 mb-1">Mensagem</label>
                        <textarea id="share-group-message" rows="6" class="w-full rounded-lg border border-neutral-300 bg-white p-3 text-sm font-mono focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30" x-model="generatedText"></textarea>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3 pt-2">
                        <x-button type="button" color="outline" class="w-full sm:w-auto" @click="window.dispatchEvent(new CustomEvent('modal-close', { detail: 'share-modal' }))">
                            Fechar
                        </x-button>
                        <x-button type="button" color="outline" class="w-full sm:w-auto" @click="window.open(`https://wa.me/?text=${encodeURIComponent(generatedText)}`, '_blank')">
                            <x-heroicon-o-chat-bubble-oval-left-ellipsis class="size-4 text-green-600" />
                            <span>WhatsApp</span>
                        </x-button>
                        <x-button type="button" class="w-full sm:w-auto" @click="executeCopy()">
                            <span class="flex items-center gap-1.5"><x-heroicon-o-clipboard-document class="size-4" /> Copiar</span>
                        </x-button>
                    </div>
                </div>
            </x-slot:content>
        </x-modal>
    </div>

    <form id="archive-form" action="{{ route('settlements.archive') }}" method="POST" class="hidden">
        @csrf
    </form>

    <form id="unarchive-form" action="{{ route('settlements.unarchive') }}" method="POST" class="hidden">
        @csrf
    </form>
</x-layouts.settlements>
