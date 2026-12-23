<x-layouts.app headerBg="bg-neutral-100">
    <x-module-navbar scrollable>
        <x-module-nav-link :href="route('settlements.index')" :current="request()->routeIs('settlements.index', 'settlements.contact.*', 'settlements.create', 'settlements.edit', 'settlements.show_item')">
            Saldos
        </x-module-nav-link>
        <x-module-nav-link :href="route('settlements.groups.index')" :current="request()->routeIs('settlements.groups.*')">
            Contas Divididas
        </x-module-nav-link>
        <x-module-nav-link :href="route('settlements.history')" :current="request()->routeIs('settlements.history', 'settlements.trashed')">
            Histórico Global
        </x-module-nav-link>
    </x-module-navbar>

    <div>
        {{ $slot }}
    </div>
</x-layouts.app>
