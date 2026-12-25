@php
    $items = [
        // Ações rápidas
        ['id' => 'action-new-tx', 'group' => 'Ações rápidas', 'label' => 'Nova transação', 'keywords' => 'despesa receita lancamento gasto compra', 'url' => route('financial.transactions.create'), 'shortcut' => null, 'icon' => 'plus'],
        ['id' => 'action-split', 'group' => 'Ações rápidas', 'label' => 'Dividir conta', 'keywords' => 'rateio acertos amigos grupo', 'url' => route('settlements.groups.create'), 'shortcut' => null, 'icon' => 'split'],
        ['id' => 'action-new-contact', 'group' => 'Ações rápidas', 'label' => 'Novo contato', 'keywords' => 'pessoa amigo cadastro', 'url' => route('contacts.create'), 'shortcut' => null, 'icon' => 'user'],
        ['id' => 'action-new-recurrence', 'group' => 'Ações rápidas', 'label' => 'Nova recorrência', 'keywords' => 'assinatura fixa mensal anual', 'url' => route('financial.recurrences.create'), 'shortcut' => null, 'icon' => 'repeat'],
        ['id' => 'action-new-account', 'group' => 'Ações rápidas', 'label' => 'Nova conta', 'keywords' => 'banco carteira investimento', 'url' => route('financial.accounts.create'), 'shortcut' => null, 'icon' => 'bank'],
        ['id' => 'action-new-card', 'group' => 'Ações rápidas', 'label' => 'Novo cartão de crédito', 'keywords' => 'fatura limite credito', 'url' => route('financial.cards.create'), 'shortcut' => null, 'icon' => 'card'],
        ['id' => 'action-theme', 'group' => 'Ações rápidas', 'label' => 'Alternar tema claro / escuro', 'keywords' => 'dark light modo aparencia', 'action' => 'toggle-theme', 'shortcut' => null, 'icon' => 'theme'],
        ['id' => 'action-shortcuts', 'group' => 'Ações rápidas', 'label' => 'Ver atalhos de teclado', 'keywords' => 'ajuda teclas keyboard shortcuts', 'action' => 'open-shortcuts', 'shortcut' => '?', 'icon' => 'help'],

        // Navegação
        ['id' => 'nav-dashboard', 'group' => 'Navegação', 'label' => 'Dashboard', 'keywords' => 'inicio home resumo', 'url' => route('dashboard'), 'shortcut' => 'G D', 'icon' => 'home'],
        ['id' => 'nav-fin-dashboard', 'group' => 'Navegação', 'label' => 'Finanças — Dashboard', 'keywords' => 'saldo projecao caixa grafico', 'url' => route('financial.dashboard'), 'shortcut' => 'G F', 'icon' => 'finance'],
        ['id' => 'nav-fin-tx', 'group' => 'Navegação', 'label' => 'Transações', 'keywords' => 'extrato movimentacoes despesas receitas', 'url' => route('financial.transactions.index'), 'shortcut' => 'G T', 'icon' => 'finance'],
        ['id' => 'nav-fin-rec', 'group' => 'Navegação', 'label' => 'Recorrências e Assinaturas', 'keywords' => 'assinaturas contas fixas mensal', 'url' => route('financial.recurrences.index'), 'shortcut' => 'G R', 'icon' => 'repeat'],
        ['id' => 'nav-fin-rep', 'group' => 'Navegação', 'label' => 'Relatórios Financeiros', 'keywords' => 'sankey evolucao categorias graficos', 'url' => route('financial.reports'), 'shortcut' => 'G L', 'icon' => 'chart'],
        ['id' => 'nav-fin-acc', 'group' => 'Navegação', 'label' => 'Contas Bancárias', 'keywords' => 'bancos carteira saldos', 'url' => route('financial.accounts.index'), 'shortcut' => 'G B', 'icon' => 'bank'],
        ['id' => 'nav-fin-cards', 'group' => 'Navegação', 'label' => 'Cartões de Crédito', 'keywords' => 'faturas limites credito', 'url' => route('financial.cards.index'), 'shortcut' => 'G C', 'icon' => 'card'],
        ['id' => 'nav-fin-tags', 'group' => 'Navegação', 'label' => 'Tags Financeiras', 'keywords' => 'categorias etiquetas', 'url' => route('financial.tags.index'), 'shortcut' => null, 'icon' => 'tag'],
        ['id' => 'nav-settlements', 'group' => 'Navegação', 'label' => 'Acertos', 'keywords' => 'dividas receber pagar pessoas', 'url' => route('settlements.index'), 'shortcut' => 'G A', 'icon' => 'scale'],
        ['id' => 'nav-settlement-groups', 'group' => 'Navegação', 'label' => 'Contas Divididas', 'keywords' => 'rateios grupos', 'url' => route('settlements.groups.index'), 'shortcut' => null, 'icon' => 'split'],
        ['id' => 'nav-contacts', 'group' => 'Navegação', 'label' => 'Contatos', 'keywords' => 'pessoas agenda amigos', 'url' => route('contacts.index'), 'shortcut' => 'G P', 'icon' => 'user'],
        ['id' => 'nav-notifications', 'group' => 'Navegação', 'label' => 'Notificações', 'keywords' => 'alertas avisos', 'url' => route('notifications.index'), 'shortcut' => 'G N', 'icon' => 'bell'],
        ['id' => 'nav-audit', 'group' => 'Navegação', 'label' => 'Logs do Sistema', 'keywords' => 'auditoria historico atividades', 'url' => route('audit.index'), 'shortcut' => null, 'icon' => 'doc'],
        ['id' => 'nav-settings', 'group' => 'Navegação', 'label' => 'Configurações', 'keywords' => 'perfil senha conta tema', 'url' => route('settings'), 'shortcut' => 'G S', 'icon' => 'settings'],
    ];

    $goShortcuts = [
        'd' => route('dashboard'),
        'f' => route('financial.dashboard'),
        't' => route('financial.transactions.index'),
        'r' => route('financial.recurrences.index'),
        'l' => route('financial.reports'),
        'b' => route('financial.accounts.index'),
        'c' => route('financial.cards.index'),
        'a' => route('settlements.index'),
        'p' => route('contacts.index'),
        'n' => route('notifications.index'),
        's' => route('settings'),
    ];
@endphp

<div
    x-data="jamesCommandPalette({
        items: {{ Js::from($items) }},
        goShortcuts: {{ Js::from($goShortcuts) }}
    })"
    @open-command-palette.window="openPalette()"
    @open-shortcuts-modal.window="openShortcuts()"
    @keydown.window="handleGlobalKeydown($event)"
>
    {{-- Command Palette --}}
    <template x-teleport="body">
        <div
            class="fixed inset-0 z-50 overflow-y-auto p-4 sm:pt-20"
            style="display: none;"
            x-show="open"
            @keydown.escape.window="if (open) closePalette()"
        >
            <div
                class="fixed inset-0 bg-neutral-900/50 transition-opacity"
                aria-hidden="true"
                x-show="open"
                x-transition:enter="motion-ease-smooth-out motion-duration-quick"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="motion-ease-smooth-out motion-duration-quick"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="closePalette()"
            ></div>

            <div
                class="relative mx-auto w-full max-w-xl overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-xl"
                role="dialog"
                aria-modal="true"
                aria-label="Busca rápida e comandos"
                x-show="open"
                x-transition:enter="motion-ease-smooth-out motion-duration-quick"
                x-transition:enter-start="opacity-0 scale-98"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="motion-ease-smooth-out motion-duration-quick"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-98"
            >
                <div class="flex items-center gap-3 border-b border-neutral-200 px-4">
                    <x-heroicon-o-magnifying-glass class="size-5 shrink-0 text-neutral-400" />
                    <input
                        type="text"
                        placeholder="Ir para tela ou executar ação..."
                        class="h-12 w-full bg-transparent text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none"
                        role="combobox"
                        aria-expanded="true"
                        aria-controls="james-cmd-listbox"
                        aria-autocomplete="list"
                        :aria-activedescendant="activeItemId"
                        x-ref="searchInput"
                        x-model="query"
                        @keydown.arrow-down.prevent="moveSelection(1)"
                        @keydown.arrow-up.prevent="moveSelection(-1)"
                        @keydown.enter.prevent="executeSelected()"
                    />
                    <kbd class="hidden sm:inline-flex items-center rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xxs font-semibold text-neutral-500">ESC</kbd>
                </div>

                <div
                    id="james-cmd-listbox"
                    role="listbox"
                    class="max-h-80 overflow-y-auto p-2"
                >
                    <template x-if="filteredItems.length === 0">
                        <div class="px-4 py-8 text-center text-sm text-neutral-500">
                            Nenhum comando encontrado para "<span class="font-semibold text-neutral-700" x-text="query"></span>".
                        </div>
                    </template>

                    <template x-for="(group, groupIndex) in groupedItems" :key="group.name">
                        <div class="mb-2 last:mb-0">
                            <div class="px-2.5 py-1.5 text-xxs font-semibold uppercase tracking-wider text-neutral-400" x-text="group.name"></div>
                            <template x-for="item in group.items" :key="item.id">
                                <button
                                    type="button"
                                    role="option"
                                    class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-lg px-2.5 py-2 text-left text-sm transition-colors motion-duration-quick"
                                    :id="'cmd-opt-' + item.id"
                                    :aria-selected="selectedIndex === item._flatIndex"
                                    :class="selectedIndex === item._flatIndex ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-neutral-700 hover:bg-neutral-100'"
                                    @mouseenter="selectedIndex = item._flatIndex"
                                    @click="executeItem(item)"
                                >
                                    <span class="truncate" x-text="item.label"></span>
                                    <template x-if="item.shortcut">
                                        <kbd class="shrink-0 rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xxs font-semibold text-neutral-500" x-text="item.shortcut"></kbd>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="flex items-center justify-between border-t border-neutral-200 bg-neutral-50 px-4 py-2 text-xxs text-neutral-500">
                    <div class="flex items-center gap-3">
                        <span><kbd class="rounded border border-neutral-200 bg-white px-1 py-0.5 font-semibold">↑↓</kbd> navegar</span>
                        <span><kbd class="rounded border border-neutral-200 bg-white px-1 py-0.5 font-semibold">↵</kbd> abrir</span>
                    </div>
                    <span><kbd class="rounded border border-neutral-200 bg-white px-1 py-0.5 font-semibold">?</kbd> atalhos</span>
                </div>
            </div>
        </div>
    </template>

    {{-- Modal de Atalhos (?) --}}
    <template x-teleport="body">
        <div
            class="fixed inset-0 z-50 overflow-y-auto p-4 sm:pt-20"
            style="display: none;"
            x-show="shortcutsOpen"
            @keydown.escape.window="if (shortcutsOpen) closeShortcuts()"
        >
            <div
                class="fixed inset-0 bg-neutral-900/50 transition-opacity"
                aria-hidden="true"
                x-show="shortcutsOpen"
                @click="closeShortcuts()"
            ></div>

            <div
                class="relative mx-auto w-full max-w-lg overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-xl"
                role="dialog"
                aria-modal="true"
                aria-labelledby="james-shortcuts-title"
                x-show="shortcutsOpen"
            >
                <div class="flex items-center justify-between border-b border-neutral-200 px-5 py-4">
                    <h3 id="james-shortcuts-title" class="text-base font-bold text-neutral-900">Atalhos de Teclado</h3>
                    <button
                        type="button"
                        class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-neutral-500 hover:bg-neutral-100 hover:text-neutral-900"
                        aria-label="Fechar atalhos"
                        @click="closeShortcuts()"
                    >
                        <x-heroicon-o-x-mark class="size-5" />
                    </button>
                </div>

                <div class="space-y-5 p-5 text-sm">
                    <div>
                        <h4 class="mb-2 text-xs font-semibold uppercase tracking-wider text-neutral-400">Globais</h4>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-neutral-700">Abrir busca rápida (Command Palette)</span>
                                <kbd class="rounded border border-neutral-200 bg-neutral-100 px-2 py-0.5 text-xs font-semibold text-neutral-700" x-text="isMac ? '⌘ K' : 'Ctrl K'"></kbd>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-neutral-700">Focar busca na tela atual</span>
                                <kbd class="rounded border border-neutral-200 bg-neutral-100 px-2 py-0.5 text-xs font-semibold text-neutral-700">/</kbd>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-neutral-700">Mostrar esta ajuda</span>
                                <kbd class="rounded border border-neutral-200 bg-neutral-100 px-2 py-0.5 text-xs font-semibold text-neutral-700">?</kbd>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="mb-2 text-xs font-semibold uppercase tracking-wider text-neutral-400">Ir para (tecle G e depois a letra)</h4>
                        <div class="grid grid-cols-2 gap-x-6 gap-y-2">
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Dashboard</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G D</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Finanças</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G F</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Transações</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G T</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Recorrências</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G R</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Relatórios</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G L</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Contas</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G B</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Cartões</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G C</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Acertos</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G A</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Contatos</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G P</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Notificações</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G N</kbd></div>
                            <div class="flex items-center justify-between"><span class="text-neutral-700">Configurações</span><kbd class="rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xs font-semibold text-neutral-700">G S</kbd></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

@once
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('jamesCommandPalette', ({ items, goShortcuts }) => ({
        open: false,
        shortcutsOpen: false,
        query: '',
        selectedIndex: 0,
        items,
        goShortcuts,
        previousFocus: null,
        gArmed: false,
        gTimer: null,
        isMac: /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent),

        normalize(text) {
            return String(text || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase();
        },

        get filteredItems() {
            const tokens = this.normalize(this.query).trim().split(/\s+/).filter(Boolean);
            const list = tokens.length === 0
                ? this.items
                : this.items.filter((item) => {
                    const haystack = this.normalize(`${item.label} ${item.keywords || ''} ${item.group}`);
                    return tokens.every((t) => haystack.includes(t));
                });

            return list.map((item, idx) => ({ ...item, _flatIndex: idx }));
        },

        get groupedItems() {
            const groups = [];
            const map = new Map();
            for (const item of this.filteredItems) {
                if (!map.has(item.group)) {
                    const entry = { name: item.group, items: [] };
                    map.set(item.group, entry);
                    groups.push(entry);
                }
                map.get(item.group).items.push(item);
            }
            return groups;
        },

        get activeItemId() {
            const item = this.filteredItems[this.selectedIndex];
            return item ? 'cmd-opt-' + item.id : null;
        },

        isTypingTarget(el) {
            if (!el) return false;
            const tag = el.tagName?.toLowerCase();
            return tag === 'input' || tag === 'textarea' || tag === 'select' || el.isContentEditable;
        },

        openPalette() {
            this.shortcutsOpen = false;
            this.previousFocus = document.activeElement;
            this.query = '';
            this.selectedIndex = 0;
            this.open = true;
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },

        closePalette() {
            this.open = false;
            this.$nextTick(() => this.previousFocus?.focus?.());
        },

        openShortcuts() {
            this.open = false;
            this.previousFocus = document.activeElement;
            this.shortcutsOpen = true;
        },

        closeShortcuts() {
            this.shortcutsOpen = false;
            this.$nextTick(() => this.previousFocus?.focus?.());
        },

        moveSelection(delta) {
            const len = this.filteredItems.length;
            if (len === 0) return;
            this.selectedIndex = (this.selectedIndex + delta + len) % len;
        },

        executeSelected() {
            const item = this.filteredItems[this.selectedIndex];
            if (item) {
                this.executeItem(item);
            }
        },

        executeItem(item) {
            this.open = false;
            if (item.action === 'toggle-theme') {
                window.jamesTheme?.toggle();
                return;
            }
            if (item.action === 'open-shortcuts') {
                this.openShortcuts();
                return;
            }
            if (item.url) {
                window.location.assign(item.url);
            }
        },

        handleGlobalKeydown(event) {
            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                this.open ? this.closePalette() : this.openPalette();
                return;
            }

            if (this.open || this.shortcutsOpen || this.isTypingTarget(event.target)) {
                return;
            }

            if (event.metaKey || event.ctrlKey || event.altKey) {
                return;
            }

            const key = event.key.toLowerCase();

            if (this.gArmed) {
                clearTimeout(this.gTimer);
                this.gArmed = false;
                if (this.goShortcuts[key]) {
                    event.preventDefault();
                    window.location.assign(this.goShortcuts[key]);
                }
                return;
            }

            if (key === 'g') {
                this.gArmed = true;
                this.gTimer = setTimeout(() => { this.gArmed = false; }, 800);
                return;
            }

            if (event.key === '/') {
                const search = document.querySelector('main input[name="search"], main input[type="search"]');
                if (search) {
                    event.preventDefault();
                    search.focus();
                    search.select?.();
                }
                return;
            }

            if (event.key === '?') {
                event.preventDefault();
                this.openShortcuts();
            }
        },
    }));
});
</script>
@endonce
