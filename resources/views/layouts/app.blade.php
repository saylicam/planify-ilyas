{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Planify') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
@php
    // Compteur global des demandes en attente (bookings.status = 0)
    $pendingCount = \App\Models\Booking::where('status', 0)->count();
@endphp

<div x-data="{ open:false }" class="min-h-screen flex">

    {{-- Sidebar (desktop) --}}
    <aside class="hidden md:flex w-72 bg-white border-r border-gray-200 flex-col shrink-0">
        {{-- Top bar + logo --}}
        <div class="h-16 flex items-center px-6 border-b">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-3">
                <span class="inline-grid h-9 w-9 place-items-center rounded-xl bg-emerald-600 text-white font-semibold">P</span>
                <div class="leading-tight">
                    <div class="text-xl font-semibold text-gray-900">Planify</div>
                    <div class="text-[12px] text-gray-500">Planifier · Pointer · Piloter</div>
                </div>
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M3.75 4.5h5.25v5.25H3.75zM15 4.5h5.25v5.25H15zM3.75 15h5.25v5.25H3.75zM15 15h5.25v5.25H15z"/></svg>
                Tableau de bord
            </x-nav-link>

            <x-nav-link :href="route('planning')" :active="request()->routeIs('planning')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 21h15v-9.75H4.5V21z"/></svg>
                Planning
            </x-nav-link>

            <x-nav-link :href="route('market.index')" :active="request()->routeIs('market.index')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M3 9.75h18M4.5 9.75V21h15V9.75"/></svg>
                Marché de créneaux
            </x-nav-link>

            @hasrole('Manager|Admin')
            <x-nav-link :href="route('approvals.index')" :active="request()->routeIs('approvals.*')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M20.25 7.5l-8.25 8.25L3.75 7.5M12 15.75V3"/></svg>
                <span>Demandes</span>
                @if($pendingCount > 0)
                    <span class="ml-auto inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs rounded-full bg-emerald-600 text-white">
                        {{ $pendingCount }}
                    </span>
                @endif
            </x-nav-link>
            @endhasrole

            <x-nav-link :href="route('reports')" :active="request()->routeIs('reports')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M3.75 19.5h16.5M7.5 10.5v6M12 7.5v9M16.5 13.5v3"/></svg>
                Rapports
            </x-nav-link>

            <x-nav-link :href="route('team')" :active="request()->routeIs('team')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 21a7.5 7.5 0 0115 0"/></svg>
                Équipe
            </x-nav-link>

            <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M10.5 6h3M7.5 21h9m1.5-7.5a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                Paramètres
            </x-nav-link>
        </nav>

        {{-- Logout --}}
        <div class="p-4 mt-auto border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round"
                         d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3-3 3m3-3H3"/></svg>
                    Se déconnecter
                </button>
            </form>
        </div>
    </aside>

    {{-- Offcanvas mobile sidebar --}}
    <div class="md:hidden" x-show="open" x-transition.opacity>
        <div class="fixed inset-0 bg-black/40" @click="open=false"></div>
        <aside class="fixed inset-y-0 left-0 w-72 bg-white border-r border-gray-200 flex flex-col z-50"
               x-show="open" x-transition>
            {{-- Top --}}
            <div class="h-16 px-6 border-b flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-3">
                    <span class="inline-grid h-9 w-9 place-items-center rounded-xl bg-emerald-600 text-white font-semibold">P</span>
                    <div class="leading-tight">
                        <div class="text-xl font-semibold text-gray-900">Planify</div>
                        <div class="text-[12px] text-gray-500">Planifier · Pointer · Piloter</div>
                    </div>
                </a>
                <button class="text-gray-600 hover:text-gray-900" @click="open=false" aria-label="Fermer">
                    ✕
                </button>
            </div>

            {{-- Nav (on réutilise les liens via @include si tu veux dédupliquer) --}}
            <div class="flex-1 overflow-y-auto p-3 space-y-1">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" @click="open=false">Tableau de bord</x-nav-link>
                <x-nav-link :href="route('planning')" :active="request()->routeIs('planning')" @click="open=false">Planning</x-nav-link>
                <x-nav-link :href="route('market.index')" :active="request()->routeIs('market.index')" @click="open=false">Marché de créneaux</x-nav-link>
                @hasrole('Manager|Admin')
                  <x-nav-link :href="route('approvals.index')" :active="request()->routeIs('approvals.*')" @click="open=false">
                    Demandes
                    @if($pendingCount > 0)
                    <span class="ml-auto inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs rounded-full bg-emerald-600 text-white">{{ $pendingCount }}</span>
                    @endif
                  </x-nav-link>
                @endhasrole
                <x-nav-link :href="route('reports')" :active="request()->routeIs('reports')" @click="open=false">Rapports</x-nav-link>
                <x-nav-link :href="route('team')" :active="request()->routeIs('team')" @click="open=false">Équipe</x-nav-link>
                <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')" @click="open=false">Paramètres</x-nav-link>
            </div>

            <div class="p-4 border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">Se déconnecter</button>
                </form>
            </div>
        </aside>
    </div>

    {{-- Contenu --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-3 sm:px-6">
            <div class="flex items-center gap-3">
                {{-- Burger mobile --}}
                <button class="md:hidden inline-flex items-center justify-center rounded-md p-2 text-gray-700"
                        @click="open = true" aria-label="Ouvrir le menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-gray-900">
                    @yield('title', '')
                </h1>
            </div>

            <div class="hidden sm:flex sm:items-center gap-4">
                {{-- 🔔 Notifications --}}
                @auth
                    @php
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                        $latestUnread = auth()->user()->unreadNotifications()->latest()->limit(10)->get();
                    @endphp
                    <div x-data="{ openNotif:false }" class="relative">
                        <button @click="openNotif = !openNotif" class="relative inline-flex items-center" aria-label="Notifications">
                            <span class="text-2xl leading-none">🔔</span>
                            @if($unreadCount)
                                <span class="absolute -top-1 -right-2 bg-red-600 text-white text-[10px] px-1.5 rounded-full">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div x-cloak x-show="openNotif" @click.outside="openNotif=false"
                             class="absolute right-0 mt-2 w-80 sm:w-96 bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden z-50">
                            <div class="px-4 py-2 border-b flex items-center justify-between">
                                <div class="font-semibold">Notifications</div>
                                <form method="POST" action="{{ route('notifications.markAllRead') }}">
                                    @csrf
                                    <button class="text-xs text-emerald-700 hover:underline">Tout marquer comme lu</button>
                                </form>
                            </div>
                            <div class="max-h-80 overflow-auto">
                                @forelse($latestUnread as $n)
                                    <div class="px-4 py-3 border-b">
                                        <div class="text-sm">
                                            <span class="font-medium">{{ $n->data['employee_name'] ?? 'Employé' }}</span>
                                            s'est pointé (<span class="uppercase">{{ $n->data['direction'] ?? '?' }}</span>)
                                            — shift #{{ $n->data['shift_id'] ?? '?' }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ \Illuminate\Support\Carbon::parse($n->created_at)->diffForHumans() }}
                                        </div>
                                        <div class="mt-2">
                                            <form method="POST" action="{{ route('notifications.markRead', $n->id) }}">
                                                @csrf
                                                <button class="text-xs text-gray-700 hover:underline">Marquer comme lu</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-4 py-6 text-sm text-gray-500">Aucune notification non lue.</div>
                                @endforelse
                            </div>
                            <div class="px-4 py-2 text-right">
                                <a href="{{ route('notifications.index') }}" class="text-sm text-gray-700 hover:underline">Voir toutes</a>
                            </div>
                        </div>
                    </div>
                @endauth

                {{-- Profil --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-700 hover:text-gray-900 focus:outline-none">
                            <div>{{ auth()->user()->name }}</div>
                            <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        {{-- Contenu --}}
        <main class="px-3 sm:px-6 py-6">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>
    </div>
</div>

@livewireScripts
</body>
</html>
