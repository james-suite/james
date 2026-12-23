<x-layouts.app>
    {{-- Cabeçalho --}}
    <div class="mb-6">
        <h2 class="text-2xl font-medium mb-2">
            Perfil
        </h2>
        <p class="mt-1 text-base text-neutral-600">
            Gerencie seu perfil e configurações da conta.
        </p>
    </div>

    <div class="max-w-2xl mx-auto space-y-12 pb-5">
        {{-- Informações do Perfil --}}
        <section>
            <x-section-header title="Informações do Perfil" icon="heroicon-o-user" />
            <p class="mt-1 text-sm text-neutral-600">
                Atualize as informações de perfil da sua conta.
            </p>

            <form method="post" action="{{ route('user-profile-information.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('put')

                <div class="space-y-3">
                    <x-form-input name="name" type="text" label="Nome" class="w-full" :value="old('name', auth()->user()->name)" bag="updateProfileInformation" />

                    <x-form-input name="email" type="email" label="Email" class="w-full" :value="old('email', auth()->user()->email)" bag="updateProfileInformation" />
                </div>

                <div class="flex items-center gap-4">
                    <x-button type="submit">Salvar</x-button>
                    @if (session('status') === 'profile-information-updated')
                        <p class="text-sm text-green-600 font-medium">Perfil atualizado com sucesso.</p>
                    @endif
                </div>
            </form>
        </section>

        <hr class="border-neutral-200" />

        {{-- Atualizar Senha --}}
        <section>
            <x-section-header title="Atualizar Senha" icon="heroicon-o-key" />
            <p class="mt-1 text-sm text-neutral-600">
                Certifique-se de que sua conta esteja usando uma senha longa e aleatória para se manter segura.
            </p>

            <form method="post" action="{{ route('user-password.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('put')

                <div class="space-y-3" x-data="{ showRules: false }">
                    <x-password-rules />

                    <x-form-input name="current_password" type="password" label="Senha Atual" class="w-full" bag="updatePassword"
                        viewable />

                    <x-form-input name="password" type="password" label="Nova Senha" class="w-full" bag="updatePassword"
                        viewable />

                    <x-form-input name="password_confirmation" type="password" label="Confirmar Nova Senha" class="w-full" bag="updatePassword"
                        viewable />
                </div>

                <div class="flex items-center gap-4">
                    <x-button type="submit">Salvar Senha</x-button>
                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-green-600 font-medium">Senha atualizada com sucesso.</p>
                    @endif
                </div>
            </form>
        </section>

        <hr class="border-neutral-200" />

        {{-- Aparência --}}
        <section>
            <x-section-header title="Aparência" icon="heroicon-o-sun" />
            <p class="mt-1 text-sm text-neutral-600">
                Escolha o tema visual exibido neste dispositivo.
            </p>

            <div
                class="mt-6 grid grid-cols-3 gap-2.5"
                role="radiogroup"
                aria-label="Tema visual"
                x-data="{
                    mode: window.jamesTheme ? window.jamesTheme.get() : 'light',
                    setMode(next) {
                        this.mode = next;
                        window.jamesTheme?.set(next);
                    },
                }"
                @james-theme-changed.window="mode = $event.detail.mode"
            >
                <button
                    type="button"
                    role="radio"
                    class="flex cursor-pointer flex-col gap-1 rounded-lg border p-3 text-left transition-colors motion-duration-quick"
                    :aria-checked="(mode === 'light').toString()"
                    :class="mode === 'light' ? 'border-accent bg-brand-50' : 'border-neutral-200 bg-white hover:border-neutral-300 hover:bg-neutral-50'"
                    @click="setMode('light')"
                >
                    <span class="flex items-center gap-1.5 text-sm font-semibold" :class="mode === 'light' ? 'text-accent-ink' : 'text-neutral-900'">
                        <x-heroicon-o-sun class="size-4 shrink-0" />
                        Claro
                    </span>
                    <span class="text-xs text-neutral-600">Papel quente</span>
                </button>

                <button
                    type="button"
                    role="radio"
                    class="flex cursor-pointer flex-col gap-1 rounded-lg border p-3 text-left transition-colors motion-duration-quick"
                    :aria-checked="(mode === 'dark').toString()"
                    :class="mode === 'dark' ? 'border-accent bg-brand-50' : 'border-neutral-200 bg-white hover:border-neutral-300 hover:bg-neutral-50'"
                    @click="setMode('dark')"
                >
                    <span class="flex items-center gap-1.5 text-sm font-semibold" :class="mode === 'dark' ? 'text-accent-ink' : 'text-neutral-900'">
                        <x-heroicon-o-moon class="size-4 shrink-0" />
                        Escuro
                    </span>
                    <span class="text-xs text-neutral-600">Carvão suave</span>
                </button>

                <button
                    type="button"
                    role="radio"
                    class="flex cursor-pointer flex-col gap-1 rounded-lg border p-3 text-left transition-colors motion-duration-quick"
                    :aria-checked="(mode === 'system').toString()"
                    :class="mode === 'system' ? 'border-accent bg-brand-50' : 'border-neutral-200 bg-white hover:border-neutral-300 hover:bg-neutral-50'"
                    @click="setMode('system')"
                >
                    <span class="flex items-center gap-1.5 text-sm font-semibold" :class="mode === 'system' ? 'text-accent-ink' : 'text-neutral-900'">
                        <x-heroicon-o-computer-desktop class="size-4 shrink-0" />
                        Sistema
                    </span>
                    <span class="text-xs text-neutral-600">Automático</span>
                </button>
            </div>
        </section>
    </div>
</x-layouts.app>
