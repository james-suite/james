@php
    $routeTitle = match (true) {
        request()->routeIs('dashboard') => 'Dashboard',
        request()->routeIs('contacts.groups.*') => 'Grupos de Contatos',
        request()->routeIs('contacts.show') => isset($contact) ? $contact->name : 'Contato',
        request()->routeIs('contacts.*') => 'Contatos',
        request()->routeIs('financial.dashboard') => 'Dashboard Financeiro',
        request()->routeIs('financial.transactions.*') => 'Transações',
        request()->routeIs('financial.recurrences.*') => 'Recorrências',
        request()->routeIs('financial.reports*') => 'Relatórios',
        request()->routeIs('financial.accounts.*') => 'Contas Financeiras',
        request()->routeIs('financial.cards.invoices.*') => 'Fatura de Cartão',
        request()->routeIs('financial.cards.*') => 'Cartões de Crédito',
        request()->routeIs('financial.tags.*') => 'Tags',
        request()->routeIs('settlements.groups.*') => 'Contas Divididas',
        request()->routeIs('settlements.history') => 'Histórico de Acertos',
        request()->routeIs('settlements.trashed') => 'Lixeira de Acertos',
        request()->routeIs('settlements.contact.show') => isset($contact) ? $contact->name . ' — Acertos' : 'Extrato de Acerto',
        request()->routeIs('settlements.*') => 'Acertos',
        request()->routeIs('notifications.*') => 'Notificações',
        request()->routeIs('audit.*') => 'Logs do Sistema',
        request()->routeIs('settings') => 'Configurações',
        request()->routeIs('login') => 'Entrar',
        default => null,
    };
    $resolvedTitle = $title ?? $routeTitle;
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

<title>{{ $resolvedTitle ? $resolvedTitle . ' — ' . config('app.name') : config('app.name') }}</title>

<link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<link rel="shortcut icon" href="/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
<meta name="apple-mobile-web-app-capable" content="yes" />
<meta name="mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
<meta name="apple-mobile-web-app-title" content="James" />
<meta name="theme-color" content="#f2f2ef" id="james-theme-color" />
<link rel="manifest" href="/site.webmanifest" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

<script>
    (() => {
        const storageKey = 'james_tema';
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

        const normalize = (value) => (value === 'dark' || value === 'light' || value === 'system') ? value : 'light';

        const resolveIsDark = (mode) => mode === 'dark' || (mode === 'system' && mediaQuery.matches);

        const apply = (mode, notify = false) => {
            const normalized = normalize(mode);
            const isDark = resolveIsDark(normalized);
            const root = document.documentElement;
            if (notify) {
                root.classList.add('theme-switching');
            }
            root.classList.toggle('dark', isDark);
            const themeMeta = document.getElementById('james-theme-color');
            if (themeMeta) {
                themeMeta.setAttribute('content', isDark ? '#171716' : '#f2f2ef');
            }
            if (notify) {
                void root.offsetHeight;
                requestAnimationFrame(() => {
                    root.classList.remove('theme-switching');
                });
                window.dispatchEvent(new CustomEvent('james-theme-changed', {
                    detail: { mode: normalized, isDark },
                }));
            }
            return isDark;
        };

        const getMode = () => {
            try {
                return normalize(localStorage.getItem(storageKey));
            } catch {
                return 'light';
            }
        };

        window.jamesTheme = {
            get() {
                return getMode();
            },
            isDark() {
                return document.documentElement.classList.contains('dark');
            },
            set(mode) {
                const normalized = normalize(mode);
                try {
                    localStorage.setItem(storageKey, normalized);
                } catch {}
                return apply(normalized, true);
            },
            toggle() {
                return this.set(this.isDark() ? 'light' : 'dark');
            },
        };

        apply(getMode(), false);

        const onSystemChange = () => {
            if (getMode() === 'system') {
                apply('system', true);
            }
        };

        if (typeof mediaQuery.addEventListener === 'function') {
            mediaQuery.addEventListener('change', onSystemChange);
        } else if (typeof mediaQuery.addListener === 'function') {
            mediaQuery.addListener(onSystemChange);
        }
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
