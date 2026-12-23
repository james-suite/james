@php
    $defaultAccountId = $defaultAccountId ?? ($accounts->count() === 1 ? $accounts->first()->id : null);
    $defaultCardId = $defaultCardId ?? ($cards->count() === 1 ? $cards->first()->id : null);
    $existingAccountId = isset($settlementGroup) && $settlementGroup->financialTransaction
        ? $settlementGroup->financialTransaction->financial_account_id
        : null;
    $existingCardId = isset($settlementGroup) && $settlementGroup->financialTransaction && $settlementGroup->financialTransaction->invoice
        ? $settlementGroup->financialTransaction->invoice->financial_credit_card_id
        : null;
    $selectedAccountId = old('financial_account_id', $existingAccountId ?? $defaultAccountId);
    $selectedCardId = old('financial_credit_card_id', $existingCardId ?? $defaultCardId);
    $calculatedFieldClasses = 'flex h-11 w-full items-center rounded-xl border border-neutral-200 bg-neutral-100 px-4 text-sm font-medium text-neutral-500 shadow-xs';
    $calculatedAmountClasses = $calculatedFieldClasses . ' justify-end text-neutral-700';
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-start">


    <!-- Left Column: Main Data -->
    <div class="lg:col-span-8 flex flex-col gap-4 sm:gap-6">
        <!-- Dados Gerais -->
        <x-card>
            <div class="flex flex-col gap-4 sm:gap-6">
                <x-form-input label="Descrição" name="description" :value="old('description', isset($settlementGroup) ? $settlementGroup->description : '')" placeholder="Ex: Jantar, viagem, presente..." autofocus />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 items-start">
                    <div>
                        <div x-show="mode === 'equal'">
                            <x-form-input label="Valor Total (R$)" name="total_amount" :currency="true" placeholder="0,00" x-model="totalAmount" />
                        </div>
                        <div x-show="mode === 'exact'" style="display: none;">
                            <label class="block text-sm font-medium text-neutral-700 mb-1">Valor Total (R$)</label>
                            <div class="{{ $calculatedFieldClasses }}">
                                <span x-text="formatMoney(calculatedTotal)"></span>
                            </div>
                            <input type="hidden" name="total_amount" :value="calculatedTotal.toFixed(2)">
                        </div>
                    </div>
                    <div>
                        <x-form-input label="Data" name="date" type="date" :value="old('date', isset($settlementGroup) ? $settlementGroup->date->format('Y-m-d') : \Carbon\Carbon::today()->format('Y-m-d'))" />
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Participantes -->
        <x-card>
            <div class="flex items-center justify-between gap-3 mb-6">
                <h3 class="text-xs font-bold text-neutral-400 uppercase tracking-widest">Participantes</h3>

                <div class="relative" x-show="!includeMe || allContacts.length > contacts.length" @click.outside="contactPickerOpen = false">
                    <x-button
                        type="button"
                        color="outline"
                        class="min-h-11! py-2! px-3! text-xs! bg-white"
                        @click="contactPickerOpen = !contactPickerOpen; if (contactPickerOpen) $nextTick(() => $refs.contactSearchInput?.focus())"
                    >
                        <x-heroicon-o-user-plus class="size-4" />
                        <span>Adicionar pessoa</span>
                    </x-button>

                    <div
                        class="absolute right-0 z-20 mt-2 w-72 rounded-xl border border-neutral-200 bg-white p-2"
                        x-show="contactPickerOpen"
                        x-cloak
                    >
                        <input
                            type="text"
                            x-ref="contactSearchInput"
                            x-model="contactSearch"
                            placeholder="Buscar contato..."
                            class="mb-2 h-9 w-full rounded-lg border border-neutral-200 bg-white px-3 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30"
                            @keydown.escape.prevent.stop="contactPickerOpen = false"
                        >
                        <ul class="max-h-52 overflow-y-auto space-y-0.5">
                            <li x-show="!includeMe">
                                <button
                                    type="button"
                                    class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-sm text-neutral-900 hover:bg-accent/10 cursor-pointer"
                                    @click="includeMe = true; contactPickerOpen = false"
                                >
                                    <span class="flex size-7 items-center justify-center rounded-md bg-accent/20 text-xs font-bold text-accent shrink-0">EU</span>
                                    <span class="truncate font-semibold">Minha Parte</span>
                                </button>
                            </li>
                            <template x-for="candidate in availableContactsToAdd" :key="candidate.id">
                                <li>
                                    <button
                                        type="button"
                                        class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-sm text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900 cursor-pointer"
                                        @click="addContact(candidate)"
                                    >
                                        <template x-if="candidate.avatar_url">
                                            <img :src="candidate.avatar_url" :alt="candidate.name" class="size-7 rounded-md object-cover border border-neutral-200 shrink-0">
                                        </template>
                                        <template x-if="!candidate.avatar_url">
                                            <span class="flex size-7 items-center justify-center rounded-md bg-neutral-200 text-xs font-medium text-neutral-700 shrink-0" x-text="candidate.initials"></span>
                                        </template>
                                        <span class="truncate font-medium" x-text="candidate.name"></span>
                                    </button>
                                </li>
                            </template>
                            <li class="px-2.5 py-3 text-center text-xs text-neutral-400" x-show="includeMe && availableContactsToAdd.length === 0">
                                Nenhum contato disponível.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <input type="hidden" name="include_me" :value="includeMe ? 1 : 0">

                <!-- Minha Parte -->
                <div class="flex items-center gap-4 p-4 rounded-xl border border-accent/30 bg-accent/5" x-show="includeMe">
                    <div class="shrink-0 flex items-center justify-center w-10 h-10 rounded-md bg-accent/20 text-accent font-bold text-sm">
                        EU
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-sm font-semibold text-neutral-900">Minha Parte</span>
                        <template x-if="mode === 'equal'">
                            <p class="text-xs text-neutral-500 mt-0.5">Absorve o resto dos centavos</p>
                        </template>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <div class="w-36">
                            <template x-if="mode === 'equal'">
                                <div class="{{ $calculatedAmountClasses }}">
                                    <span x-text="formatMoney(calculatedMyAmount)"></span>
                                </div>
                            </template>
                            <template x-if="mode === 'exact'">
                                <x-form-input name="my_amount" :currency="true" placeholder="0,00" class="text-right font-medium" x-model="myAmount" />
                            </template>
                        </div>
                        <button
                            type="button"
                            class="flex size-11 items-center justify-center rounded-lg text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                            aria-label="Remover minha parte"
                            @click="includeMe = false; myAmount = '0.00'"
                        >
                            <x-heroicon-o-x-mark class="size-4" />
                        </button>
                    </div>
                </div>
                <template x-if="mode === 'equal' || !includeMe">
                    <input type="hidden" name="my_amount" :value="(mode === 'equal' ? calculatedMyAmount : 0).toFixed(2)">
                </template>

                <!-- Contatos -->
                <template x-for="(contact, index) in contacts" :key="contact.id">
                    <div class="flex items-center gap-4 p-4 rounded-xl border border-neutral-200 bg-white">
                        <div class="shrink-0">
                            <template x-if="contact.avatar_url">
                                <img :src="contact.avatar_url" :alt="contact.name" class="w-10 h-10 rounded-md object-cover border border-neutral-200">
                            </template>
                            <template x-if="!contact.avatar_url">
                                <div class="flex items-center justify-center w-10 h-10 rounded-md bg-neutral-200 border border-neutral-300 text-neutral-700 font-medium text-sm" x-text="contact.initials"></div>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="text-sm font-semibold text-neutral-900 truncate block" x-text="contact.name"></span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="w-36">
                                <input type="hidden" :name="'contacts[' + index + '][id]'" :value="contact.id">
                                <template x-if="mode === 'equal'">
                                    <div class="{{ $calculatedAmountClasses }}">
                                        <span x-text="formatMoney(parseFloat(contact.amount) || 0)"></span>
                                        <input type="hidden" :name="'contacts[' + index + '][amount]'" :value="contact.amount">
                                    </div>
                                </template>
                                <template x-if="mode === 'exact'">
                                    <x-form-input :name="''" x-bind:name="'contacts[' + index + '][amount]'" :currency="true" placeholder="0,00" class="text-right font-medium" x-model="contact.amount" />
                                </template>
                            </div>
                            <button
                                type="button"
                                class="flex size-11 items-center justify-center rounded-lg text-neutral-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                                aria-label="Remover participante"
                                x-show="contacts.length > 1"
                                @click="removeContact(contact.id)"
                            >
                                <x-heroicon-o-x-mark class="size-4" />
                            </button>
                            <div class="size-11 shrink-0" x-show="contacts.length <= 1 && includeMe" aria-hidden="true"></div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Resumo -->
            <div class="mt-6 pt-4 border-t border-neutral-100 flex justify-between items-center">
                <span class="text-sm font-medium text-neutral-500">
                    <span x-text="totalPeople"></span> participante(s)
                </span>
                <div class="text-right">
                    <span class="text-xs text-neutral-400 uppercase tracking-wider">Total</span>
                    <div class="text-lg font-bold text-neutral-900" x-text="formatMoney(calculatedTotal)"></div>
                </div>
            </div>

        </x-card>

        <x-media.manager :model="isset($settlementGroup) ? $settlementGroup : null" class="mt-4 sm:mt-6" />
    </div>

    <!-- Right Column: Configurações -->
    <div class="lg:col-span-4 flex flex-col">
        <x-card class="space-y-6">
            <h3 class="text-xs font-bold text-neutral-400 uppercase tracking-widest mb-4">Configurações</h3>

            {{-- Modo de Divisão --}}
            <x-radio-block-group legend="Modo de Divisão">
                <x-radio-block name="mode" x-model="mode" value="equal" icon="heroicon-o-equals" label="Partes Iguais" />
                <x-radio-block name="mode" x-model="mode" value="exact" icon="heroicon-o-pencil" label="Valores Exatos" />
            </x-radio-block-group>

            {{-- Transação Financeira --}}
            <div class="space-y-4 pt-4 border-t border-neutral-100">
                <input type="hidden" name="create_transaction" value="0">
                <x-switch name="create_transaction" x-model="createTransaction" label="Criar Transação?" value="1" color="accent" />

                <div class="space-y-4 pt-2" x-show="createTransaction" x-transition>
                    <x-radio-block-group legend="Onde">
                        <x-radio-block name="targetType_dummy" x-model="targetType" value="account" icon="heroicon-o-building-library" label="Conta" />
                        <x-radio-block name="targetType_dummy" x-model="targetType" value="card" icon="heroicon-o-credit-card" label="Cartão" />
                    </x-radio-block-group>

                    <input type="hidden" name="targetType" :value="targetType">
                    <x-error name="targetType" />

                    <div>
                        <div x-show="targetType === 'account'">
                            <x-form-select name="financial_account_id" ::disabled="targetType !== 'account'">
                                <option value="">Selecione uma conta...</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}" @selected($selectedAccountId == $account->id)>{{ $account->name }}</option>
                                @endforeach
                            </x-form-select>
                        </div>
                        <div x-show="targetType === 'card'" style="display: none;">
                            <x-form-select name="financial_credit_card_id" ::disabled="targetType !== 'card'">
                                <option value="">Selecione um cartão...</option>
                                @foreach($cards as $card)
                                    <option value="{{ $card->id }}" @selected($selectedCardId == $card->id)>{{ $card->name }}</option>
                                @endforeach
                            </x-form-select>
                        </div>
                    </div>

                    <div class="pt-2" x-show="includeMe">
                        <x-tags-selector name="tags[]" :options="$tags" label="Categoria (Minha Parte)" :value="old('tags', isset($existingTagIds) ? $existingTagIds : [])" :primaryValue="old('primary_tag_id', isset($existingPrimaryTagId) ? $existingPrimaryTagId : null)" />
                    </div>
                </div>
            </div>
        </x-card>
    </div>
</div>
