<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
};
?>

{{-- ==== Vue (1 SEUL tag racine) ==== --}}
<div class="w-full max-w-md">
    {{-- Carte --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        {{-- En-tête brandée, sans icône --}}
        <div class="px-6 pt-6 text-center">
            <div class="text-2xl font-bold text-gray-900">Planify</div>
            <div class="mt-1 text-xs tracking-wide text-emerald-700/90">Planifier • Pointer • Piloter</div>
        </div>

        <div class="px-6 pt-5">
            <h1 class="text-lg font-semibold text-gray-900 text-center">Connexion</h1>
            <p class="mt-1 text-sm text-gray-500 text-center">
                Accédez à votre tableau de bord et à vos shifts
            </p>
        </div>

        {{-- Messages de session --}}
        <div class="px-6">
            <x-auth-session-status class="mt-4" :status="session('status')" />
        </div>

        <form wire:submit="login" class="px-6 pb-6 pt-4 space-y-5">
            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    wire:model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="prenom.nom@exemple.com"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            {{-- Mot de passe --}}
            <div>
                <div class="flex items-center justify-between">
                    <x-input-label for="password" :value="__('Mot de passe')" />
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" wire:navigate
                           class="text-sm text-emerald-700 hover:text-emerald-800">
                            {{ __('Mot de passe oublié ?') }}
                        </a>
                    @endif
                </div>

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    wire:model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            {{-- Options --}}
            <div class="flex items-center justify-between">
                <label for="remember" class="inline-flex items-center">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        wire:model="form.remember"
                        class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500"
                    >
                    <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
                </label>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" wire:navigate
                       class="text-sm text-gray-600 hover:text-gray-800">
                        Créer un compte
                    </a>
                @endif
            </div>

            {{-- Bouton --}}
            <x-primary-button
                class="w-full justify-center bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500">
                {{ __('Se connecter') }}
            </x-primary-button>
        </form>
    </div>

    {{-- Footer minimal --}}
    <p class="mt-4 text-center text-xs text-gray-500">
        © {{ now()->year }} {{ config('app.name','Planify') }} — Tous droits réservés
    </p>
</div>

