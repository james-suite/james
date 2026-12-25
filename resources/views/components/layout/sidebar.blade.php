@props(['headerBg' => null, 'unreadNotificationCount' => 0])

<aside
    id="main-navigation"
    class="hidden lg:flex lg:w-64 lg:shrink-0 lg:h-full flex-col gap-4 rounded-xl border border-neutral-200 bg-neutral-50 p-4"
>
    <div class="flex items-center justify-between px-1">
        <a href="{{ route('dashboard') }}">
            <x-app-logo />
        </a>
        <button
            type="button"
            class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg border border-neutral-200 bg-white text-neutral-600 transition-colors motion-duration-quick hover:border-neutral-300 hover:bg-neutral-100 hover:text-neutral-900"
            aria-label="Alternar tema"
            title="Alternar tema"
            x-data="{ dark: window.jamesTheme ? window.jamesTheme.isDark() : false }"
            @james-theme-changed.window="dark = $event.detail.isDark"
            @click="window.jamesTheme?.toggle()"
        >
            <x-heroicon-o-moon class="size-4" x-show="!dark" />
            <x-heroicon-o-sun class="size-4" x-show="dark" x-cloak />
        </button>
    </div>

    <button
        type="button"
        class="flex h-9 w-full cursor-pointer items-center justify-between gap-2 rounded-lg border border-neutral-200 bg-white px-2.5 text-xs text-neutral-500 transition-colors motion-duration-quick hover:border-neutral-300 hover:bg-neutral-100 hover:text-neutral-800"
        aria-label="Abrir busca rápida"
        x-data="{ isMac: /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent) }"
        @click="$dispatch('open-command-palette')"
    >
        <span class="flex items-center gap-2 truncate">
            <x-heroicon-o-magnifying-glass class="size-3.5 shrink-0 text-neutral-400" />
            <span class="truncate">Ir para...</span>
        </span>
        <kbd class="shrink-0 rounded border border-neutral-200 bg-neutral-100 px-1.5 py-0.5 text-xxs font-semibold text-neutral-500" x-text="isMac ? '⌘K' : 'Ctrl K'"></kbd>
    </button>

    <nav aria-label="Navegação principal" class="flex min-h-0 flex-1 flex-col space-y-0.5 overflow-y-auto">
        {{ $slot }}
    </nav>

    <x-dropdown position="top" class="mt-auto" contentClass="w-full">
        <x-slot name="trigger">
            <button type="button" class="w-full flex items-center rounded-lg p-1 transition-colors motion-duration-quick hover:bg-neutral-800/5 group cursor-pointer">
                <x-avatar :model="auth()->user()" />
                <span class="mx-2 text-sm font-medium truncate text-neutral-800/80 group-hover:text-neutral-800">{{ auth()->user()->name }}</span>
                <div class="ms-auto text-neutral-800/80 group-hover:text-neutral-800">
                    <x-heroicon-m-chevron-down class="h-5 w-5 transition-transform duration-200 ease-out" x-bind:class="{ 'rotate-180': open }" />
                </div>
            </button>
        </x-slot>

        <x-slot name="content">
            <div class="flex items-center gap-2 p-2">
                <x-avatar :model="auth()->user()" />
                <div class="truncate">
                    <div class="text-sm font-semibold text-neutral-800 truncate">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-xs text-neutral-500 truncate">
                        {{ auth()->user()->email }}
                    </div>
                </div>
            </div>

            <hr class="my-1 border-neutral-200">

            <a href="{{ route('settings') }}"
                class="flex w-full items-center gap-2 rounded-md px-2 py-2 text-left text-sm text-neutral-700 transition-colors motion-duration-quick hover:bg-neutral-100 hover:text-neutral-900">
                <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                Configurações
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-2 rounded-md px-2 py-2 text-left text-sm text-red-600 transition-colors motion-duration-quick hover:bg-red-50 cursor-pointer">
                    <x-heroicon-m-arrow-right-start-on-rectangle class="w-5 h-5" />
                    Sair
                </button>
            </form>
        </x-slot>
    </x-dropdown>
</aside>

<header
    class="sticky top-0 z-20 flex shrink-0 items-center justify-between px-4 w-full min-h-14 border-b border-neutral-200 bg-neutral-100 dark:bg-neutral-950 lg:hidden"
    style="padding-top: env(safe-area-inset-top, 0px); padding-left: max(1rem, env(safe-area-inset-left, 0px)); padding-right: max(1rem, env(safe-area-inset-right, 0px));"
>
    <a href="{{ route('dashboard') }}" class="flex items-center">
        <x-app-logo />
    </a>

    <div class="flex items-center gap-1">
        <a
            href="{{ route('notifications.index') }}"
            class="relative inline-flex size-11 items-center justify-center rounded-lg text-neutral-700 transition-colors motion-duration-quick hover:bg-neutral-800/5"
            aria-label="Notificações"
        >
            <x-heroicon-o-bell class="size-5" />
            @if($unreadNotificationCount > 0)
                <span class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-xxs font-bold leading-none text-white">
                    {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                </span>
            @endif
        </a>

        <button
            type="button"
            class="inline-flex size-11 cursor-pointer items-center justify-center rounded-lg text-neutral-700 transition-colors motion-duration-quick hover:bg-neutral-800/5"
            aria-label="Alternar tema"
            title="Alternar tema"
            x-data="{ dark: window.jamesTheme ? window.jamesTheme.isDark() : false }"
            @james-theme-changed.window="dark = $event.detail.isDark"
            @click="window.jamesTheme?.toggle()"
        >
            <x-heroicon-o-moon class="size-5" x-show="!dark" />
            <x-heroicon-o-sun class="size-5" x-show="dark" x-cloak />
        </button>

        <x-dropdown position="bottom-end" contentClass="w-60">
        <x-slot name="trigger">
            <button
                type="button"
                class="flex items-center rounded-lg p-1 transition-colors motion-duration-quick hover:bg-neutral-800/5 group cursor-pointer gap-2"
                aria-label="Menu da conta"
            >
                <x-avatar :model="auth()->user()" />
                <div class="ms-auto text-neutral-800/80 group-hover:text-neutral-800">
                    <x-heroicon-m-chevron-down class="h-4 w-4 transition-transform duration-200 ease-out" x-bind:class="{ 'rotate-180': open }" />
                </div>
            </button>
        </x-slot>

        <x-slot name="content">
            <div class="flex items-center gap-2 p-2">
                <x-avatar :model="auth()->user()" />
                <div class="truncate">
                    <div class="text-sm font-semibold text-neutral-800 truncate">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-xs text-neutral-500 truncate">
                        {{ auth()->user()->email }}
                    </div>
                </div>
            </div>

            <hr class="my-1 border-neutral-200">

            <a href="{{ route('settings') }}"
                class="flex w-full items-center gap-2 rounded-md px-2 py-2 text-left text-sm text-neutral-700 transition-colors motion-duration-quick hover:bg-neutral-100 hover:text-neutral-900">
                <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                Configurações
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-2 rounded-md px-2 py-2 text-left text-sm text-red-600 transition-colors motion-duration-quick hover:bg-red-50 cursor-pointer">
                    <x-heroicon-m-arrow-right-start-on-rectangle class="w-5 h-5" />
                    Sair
                </button>
            </form>
        </x-slot>
    </x-dropdown>
    </div>
</header>
