@props(['unreadNotificationCount' => 0])

<div x-data="{ sheet: null }" @keydown.escape.window="sheet = null">
    <div
        class="fixed inset-0 z-40 bg-neutral-950/40 dark:bg-neutral-950/65 lg:hidden"
        x-show="sheet !== null"
        x-cloak
        x-transition:enter="transition-opacity motion-duration-fast motion-ease-smooth-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity motion-duration-quick motion-ease-smooth-out"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sheet = null"
    ></div>

    <div
        class="fixed inset-x-2 z-40 max-h-96 overflow-y-auto rounded-xl border border-neutral-300 bg-white p-3 shadow-lg lg:hidden"
        style="bottom: calc(4.25rem + max(0.25rem, calc(env(safe-area-inset-bottom, 0px) * 0.45)));"
        role="dialog"
        aria-label="Criar novo"
        x-show="sheet === 'create'"
        x-cloak
        x-transition:enter="transition motion-duration-fast motion-ease-smooth-out"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition motion-duration-quick motion-ease-smooth-out"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
    >
        <div class="mx-auto mb-2.5 h-1 w-9 rounded-full bg-neutral-300" aria-hidden="true"></div>
        <div class="mb-2.5 flex items-center justify-between">
            <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-500">Criar novo</h3>
            <button
                type="button"
                class="inline-flex h-7 cursor-pointer items-center justify-center rounded-md border border-neutral-200 bg-neutral-100 px-2 text-xs font-semibold text-neutral-600 hover:bg-neutral-200"
                @click="sheet = null"
            >
                Fechar
            </button>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('financial.transactions.create', ['import_nfce' => 1]) }}" class="col-span-2 flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-qr-code class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Importar NFC-e</span>
            </a>
            <a href="{{ route('financial.transactions.create') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-banknotes class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Transação</span>
            </a>
            <a href="{{ route('settlements.groups.create') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-chart-pie class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Dividir Conta</span>
            </a>
            <a href="{{ route('contacts.create') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-user-plus class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Contato</span>
            </a>
            <a href="{{ route('financial.accounts.create') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-building-library class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Conta</span>
            </a>
            <a href="{{ route('financial.cards.create') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-credit-card class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Cartão</span>
            </a>
            <a href="{{ route('financial.recurrences.create') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-arrow-path class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Recorrência</span>
            </a>
        </div>
    </div>

    <div
        class="fixed inset-x-2 z-40 max-h-96 overflow-y-auto rounded-xl border border-neutral-300 bg-white p-3 shadow-lg lg:hidden"
        style="bottom: calc(4.25rem + max(0.25rem, calc(env(safe-area-inset-bottom, 0px) * 0.45)));"
        role="dialog"
        aria-label="Mais módulos"
        x-show="sheet === 'more'"
        x-cloak
        x-transition:enter="transition motion-duration-fast motion-ease-smooth-out"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition motion-duration-quick motion-ease-smooth-out"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
    >
        <div class="mx-auto mb-2.5 h-1 w-9 rounded-full bg-neutral-300" aria-hidden="true"></div>
        <div class="mb-2.5 flex items-center justify-between">
            <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-500">Navegação</h3>
            <button
                type="button"
                class="inline-flex h-7 cursor-pointer items-center justify-center rounded-md border border-neutral-200 bg-neutral-100 px-2 text-xs font-semibold text-neutral-600 hover:bg-neutral-200"
                @click="sheet = null"
            >
                Fechar
            </button>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-home class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Dashboard</span>
            </a>
            <a href="{{ route('contacts.index') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-users class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Contatos</span>
            </a>
            <a href="{{ route('financial.dashboard') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-banknotes class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Finanças</span>
            </a>
            <a href="{{ route('settlements.index') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-scale class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Acertos</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="flex min-h-11 items-center justify-between gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <span class="flex min-w-0 items-center gap-2">
                    <x-heroicon-o-bell class="size-4 shrink-0 text-neutral-500" />
                    <span class="truncate">Notificações</span>
                </span>
                @if($unreadNotificationCount > 0)
                    <span class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-red-500 px-1.5 text-xxs font-bold leading-none text-white">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('audit.index') }}" class="flex min-h-11 items-center gap-2 rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-sm font-semibold text-neutral-900 hover:border-accent hover:bg-brand-50">
                <x-heroicon-o-document-text class="size-4 shrink-0 text-neutral-500" />
                <span class="truncate">Logs do Sistema</span>
            </a>
        </div>
    </div>

    <nav
        class="fixed inset-x-0 bottom-0 z-30 border-t border-neutral-200 bg-white shadow-sm lg:hidden"
        style="padding-bottom: max(0.25rem, calc(env(safe-area-inset-bottom, 0px) * 0.45)); padding-left: max(1.25rem, env(safe-area-inset-left, 0px)); padding-right: max(1.25rem, env(safe-area-inset-right, 0px));"
        aria-label="Navegação inferior mobile"
    >
        <div class="grid h-14 grid-cols-5 items-stretch">
            @php $isDashboard = request()->routeIs('dashboard'); @endphp
            <a
                href="{{ route('dashboard') }}"
                @if($isDashboard) aria-current="page" @endif
                class="relative flex min-h-12 flex-col items-center justify-center gap-1 text-xxs font-semibold transition-colors {{ $isDashboard ? 'text-brand-700' : 'text-neutral-600' }}"
            >
                @if($isDashboard)
                    <span class="absolute top-0 inset-x-5 h-0.5 rounded-b bg-accent" aria-hidden="true"></span>
                @endif
                <x-heroicon-o-home class="size-5 shrink-0" />
                <span>Dashboard</span>
            </a>

            @php $isFinancial = request()->routeIs('financial.*'); @endphp
            <a
                href="{{ route('financial.dashboard') }}"
                @if($isFinancial) aria-current="page" @endif
                class="relative flex min-h-12 flex-col items-center justify-center gap-1 text-xxs font-semibold transition-colors {{ $isFinancial ? 'text-brand-700' : 'text-neutral-600' }}"
            >
                @if($isFinancial)
                    <span class="absolute top-0 inset-x-5 h-0.5 rounded-b bg-accent" aria-hidden="true"></span>
                @endif
                <x-heroicon-o-banknotes class="size-5 shrink-0" />
                <span>Finanças</span>
            </a>

            <button
                type="button"
                class="flex min-h-12 cursor-pointer flex-col items-center justify-center transition-transform motion-duration-quick active:scale-95"
                aria-label="Criar novo"
                :aria-expanded="(sheet === 'create').toString()"
                @click="sheet = sheet === 'create' ? null : 'create'"
            >
                <span class="-mt-2 inline-flex size-11 items-center justify-center rounded-xl border-2 border-white dark:border-neutral-200 bg-accent text-neutral-950 shadow-md transition-colors motion-duration-quick">
                    <x-heroicon-o-plus class="size-6 stroke-2 transition-transform motion-duration-fast motion-ease-smooth-out" x-bind:class="{ 'rotate-45': sheet === 'create' }" />
                </span>
            </button>

            @php $isSettlements = request()->routeIs('settlements.*'); @endphp
            <a
                href="{{ route('settlements.index') }}"
                @if($isSettlements) aria-current="page" @endif
                class="relative flex min-h-12 flex-col items-center justify-center gap-1 text-xxs font-semibold transition-colors {{ $isSettlements ? 'text-brand-700' : 'text-neutral-600' }}"
            >
                @if($isSettlements)
                    <span class="absolute top-0 inset-x-5 h-0.5 rounded-b bg-accent" aria-hidden="true"></span>
                @endif
                <x-heroicon-o-scale class="size-5 shrink-0" />
                <span>Acertos</span>
            </a>

            <button
                type="button"
                class="relative flex min-h-12 cursor-pointer flex-col items-center justify-center gap-1 text-xxs font-semibold transition-[color,transform] motion-duration-quick active:scale-95"
                :class="sheet === 'more' ? 'text-brand-700' : 'text-neutral-600'"
                aria-label="Mais módulos"
                :aria-expanded="(sheet === 'more').toString()"
                @click="sheet = sheet === 'more' ? null : 'more'"
            >
                <span class="relative">
                    <x-heroicon-o-bars-3 class="size-5 shrink-0 transition-transform motion-duration-fast motion-ease-smooth-out" x-bind:class="{ 'scale-90': sheet === 'more' }" />
                </span>
                <span>Mais</span>
            </button>
        </div>
    </nav>
</div>
